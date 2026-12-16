<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TemplateCategoryController extends Controller
{
    public function index(): View
    {
        $categories = TemplateCategory::withCount('templates')->latest()->paginate(10);
        return view('admin.template_categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:template_categories,slug'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        if (TemplateCategory::where('slug', $data['slug'])->exists() && !$request->filled('slug')) {
            $data['slug'] .= '-'.time();
        }

        TemplateCategory::create($data);

        return back()->with('success', 'Kategori template berhasil ditambahkan.');
    }

    public function update(Request $request, TemplateCategory $templateCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:template_categories,slug,'.$templateCategory->id],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ]);

        $templateCategory->update($data);

        return back()->with('success', 'Kategori template berhasil diperbarui.');
    }

    public function destroy(TemplateCategory $templateCategory): RedirectResponse
    {
        if ($templateCategory->templates()->exists()) {
            return back()->withErrors(['error' => 'Kategori tidak bisa dihapus karena masih memiliki template.']);
        }

        $templateCategory->delete();
        return back()->with('success', 'Kategori template berhasil dihapus.');
    }
}