<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PublisherController extends Controller
{
    public function index(): View
    {
        $publishers = Publisher::withCount('books')->orderBy('name')->paginate(15);

        return view('admin.publishers.index', compact('publishers'));
    }

    public function create(): View
    {
        return view('admin.publishers.form', ['publisher' => new Publisher()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:publishers,name'],
            'city' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        Publisher::create($validated);

        return redirect()->route('admin.publishers.index')
            ->with('success', "Penerbit \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function edit(Publisher $publisher): View
    {
        return view('admin.publishers.form', compact('publisher'));
    }

    public function update(Request $request, Publisher $publisher): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('publishers', 'name')->ignore($publisher->id)],
            'city' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $publisher->update($validated);

        return redirect()->route('admin.publishers.index')
            ->with('success', "Penerbit \"{$publisher->name}\" berhasil diperbarui.");
    }

    public function destroy(Publisher $publisher): RedirectResponse
    {
        if ($publisher->books()->exists()) {
            return back()->with('error', "Penerbit \"{$publisher->name}\" tidak dapat dihapus karena masih memiliki buku.");
        }

        $name = $publisher->name;
        $publisher->delete();

        return redirect()->route('admin.publishers.index')
            ->with('success', "Penerbit \"{$name}\" berhasil dihapus.");
    }
}
