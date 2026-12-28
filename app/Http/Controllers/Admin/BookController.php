<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $query = Book::with(['category', 'publisher'])->latest();

        $search = trim((string) $request->input('q', ''));
        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('publisher_id')) {
            $query->where('publisher_id', $request->integer('publisher_id'));
        }

        $books = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories', 'publishers', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('admin.books.form', [
            'book' => new Book(['stock' => 10, 'weight_grams' => 300, 'is_active' => true]),
            'categories' => $categories,
            'publishers' => $publishers,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBook($request);
        $validated['slug'] = $this->makeUniqueSlug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create($validated);

        return redirect()->route('admin.books.index')
            ->with('success', "Buku \"{$validated['title']}\" berhasil ditambahkan.");
    }

    public function edit(Book $book): View
    {
        $categories = Category::orderBy('name')->get();
        $publishers = Publisher::orderBy('name')->get();

        return view('admin.books.form', compact('book', 'categories', 'publishers'));
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validateBook($request, $book);
        if ($book->title !== $validated['title']) {
            $validated['slug'] = $this->makeUniqueSlug($validated['title'], $book->id);
        }
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update($validated);

        return redirect()->route('admin.books.index')
            ->with('success', "Buku \"{$book->title}\" berhasil diperbarui.");
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->orderItems()->exists()) {
            $book->update(['is_active' => false]);
            return back()->with('error', "Buku \"{$book->title}\" sudah memiliki riwayat pesanan sehingga dinonaktifkan (tidak dihapus permanen).");
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $title = $book->title;
        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', "Buku \"{$title}\" berhasil dihapus.");
    }

    private function validateBook(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'publisher_id' => ['required', 'exists:publishers,id'],
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'isbn' => ['nullable', 'string', 'max:30', Rule::unique('books', 'isbn')->ignore($book?->id)],
            'price' => ['required', 'integer', 'min:1000'],
            'discount_price' => ['nullable', 'integer', 'min:1000', 'lt:price'],
            'stock' => ['required', 'integer', 'min:0'],
            'pages' => ['nullable', 'integer', 'min:1'],
            'published_year' => ['nullable', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'weight_grams' => ['required', 'integer', 'min:50'],
            'description' => ['required', 'string'],
            'cover_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ], [
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga normal.',
            'cover_image.mimes' => 'Cover buku harus berformat JPG, PNG, WEBP, atau SVG.',
            'cover_image.max' => 'Ukuran file cover maksimal 2 MB.',
        ]);
    }

    private function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (
            Book::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
