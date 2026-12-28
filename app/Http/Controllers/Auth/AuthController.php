<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\CartService;
use App\Support\AppPort;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function showLogin(Request $request): View
    {
        if (AppPort::isAdminPort($request)) {
            return view('auth.admin-login');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi tidak sesuai.']);
        }

        /** @var User $user */
        $user = Auth::user();

        if (AppPort::isAdminPort($request) && ! $user->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $customerUrl = AppPort::customerBaseUrl($request) . '/login';
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => "Portal ini khusus Admin Toko. Pembeli silakan masuk melalui {$customerUrl}."]);
        }

        if (AppPort::isCustomerPort($request) && $user->isAdmin()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $adminUrl = AppPort::adminBaseUrl($request) . '/login';
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => "Akun Admin harus masuk melalui Panel Admin di {$adminUrl}."]);
        }

        $request->session()->regenerate();

        if ($user->isCustomer()) {
            $this->cartService->mergeGuestCartIntoUser($user);
            return redirect()->intended(route('home'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', "Selamat datang di Panel Admin, {$user->name}.");
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'],
            'role' => User::ROLE_CUSTOMER,
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->cartService->mergeGuestCartIntoUser($user);

        return redirect()->route('home')
            ->with('success', "Akun berhasil dibuat! Selamat berbelanja di BacaYuk, {$user->name}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        $isAdminPort = AppPort::isAdminPort($request);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($isAdminPort) {
            return redirect()->route('login')
                ->with('success', 'Anda telah keluar dari Panel Admin.');
        }

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari akun.');
    }

    public function profile(Request $request): View
    {
        return view('auth.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'postal_code' => $validated['postal_code'] ?? null,
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
