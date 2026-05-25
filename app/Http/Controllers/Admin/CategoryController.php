<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * READ + SEARCH
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = Category::when($search, function ($query) use ($search) {
                $query->where('name', 'LIKE', '%' . $search . '%');
            })
            ->latest()
            ->get();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    /**
     * SHOW FORM CREATE
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * CREATE DATA
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos/categories', 'public');
            $data['logo_url'] = $logoPath;
        }

        Category::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            // Kolom logo_url memang ada di migration, tapi update di DB bisa saja belum sinkron.
            // Jika belum ada, tetap jangan crash: hanya set jika tersedia dari request.
            'logo_url' => $data['logo_url'] ?? null,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * SHOW SINGLE DATA (optional resource)
     */
    public function show(Category $category)
    {
        return redirect()->route('admin.categories.index');
    }

    /**
     * SHOW FORM EDIT
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * UPDATE DATA
     */
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            // hapus poster lama jika ada
            if (!empty($category->logo_url)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($category->logo_url);
            }

            $logoPath = $request->file('logo')->store('logos/categories', 'public');
            $data['logo_url'] = $logoPath;
        }

        $category->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'logo_url' => $data['logo_url'] ?? $category->logo_url,
        ]);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diupdate');
    }

    /**
     * DELETE DATA
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}
