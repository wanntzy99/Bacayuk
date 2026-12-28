<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoController extends Controller
{
    public function index(): View
    {
        $promos = Promo::latest()->paginate(15);

        return view('admin.promos.index', compact('promos'));
    }

    public function create(): View
    {
        return view('admin.promos.form', [
            'promo' => new Promo([
                'discount_type' => 'percentage',
                'min_purchase' => 0,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePromo($request);
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        Promo::create($validated);

        return redirect()->route('admin.promos.index')
            ->with('success', "Promo \"{$validated['code']}\" berhasil dibuat.");
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.form', compact('promo'));
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $validated = $this->validatePromo($request, $promo);
        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['is_active'] = $request->boolean('is_active');

        $promo->update($validated);

        return redirect()->route('admin.promos.index')
            ->with('success', "Promo \"{$promo->code}\" berhasil diperbarui.");
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $code = $promo->code;
        $promo->delete();

        return redirect()->route('admin.promos.index')
            ->with('success', "Promo \"{$code}\" berhasil dihapus.");
    }

    private function validatePromo(Request $request, ?Promo $promo = null): array
    {
        $rules = [
            'code' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('promos', 'code')->ignore($promo?->id)],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => ['required', 'integer', 'min:1'],
            'min_purchase' => ['required', 'integer', 'min:0'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', 'after_or_equal:valid_from'],
        ];

        if ($request->input('discount_type') === 'percentage') {
            $rules['discount_value'][] = 'max:90';
        }

        return $request->validate($rules, [
            'code.alpha_dash' => 'Kode promo hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'discount_value.max' => 'Diskon persentase maksimal 90%.',
            'valid_until.after_or_equal' => 'Tanggal selesai promo harus setelah atau sama dengan tanggal mulai.',
        ]);
    }
}
