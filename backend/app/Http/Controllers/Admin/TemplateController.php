<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use App\Models\TemplateCategory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        $templates = Template::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.templates.index', compact('templates'));
    }

    public function create(): View
    {
        $categories = TemplateCategory::where('is_active', true)->orderBy('name')->get();
        return view('admin.templates.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'template_category_id' => ['nullable', 'exists:template_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:templates,slug'],
            'description' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'string', 'max:255'],
            'view_path' => ['nullable', 'string', 'max:255'],
            'is_premium' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        if (Template::where('slug', $data['slug'])->exists() && !$request->filled('slug')) {
            $data['slug'] .= '-'.time();
        }

        Template::create($data);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil dibuat.');
    }

    public function edit(Template $template): View
    {
        $categories = TemplateCategory::where('is_active', true)->orderBy('name')->get();
        return view('admin.templates.edit', compact('template', 'categories'));
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $data = $request->validate([
            'template_category_id' => ['nullable', 'exists:template_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:templates,slug,'.$template->id],
            'description' => ['nullable', 'string'],
            'preview_image' => ['nullable', 'string', 'max:255'],
            'view_path' => ['nullable', 'string', 'max:255'],
            'is_premium' => ['boolean'],
            'is_active' => ['boolean'],
        ]);

        $template->update($data);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        if ($template->invitations()->exists()) {
            return back()->withErrors(['error' => 'Template tidak bisa dihapus karena sudah digunakan undangan.']);
        }

        $template->delete();
        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil dihapus.');
    }
}