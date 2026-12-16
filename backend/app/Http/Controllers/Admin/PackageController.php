<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\PackageFeature;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::withCount('subscriptions')
            ->orderBy('sort_order')
            ->orderBy('price')
            ->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:packages,slug'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'max_invitations' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'features.*.key' => ['required', 'string', 'max:100'],
            'features.*.label' => ['required', 'string', 'max:255'],
            'features.*.value' => ['nullable', 'string', 'max:255'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);
        if (Package::where('slug', $data['slug'])->exists() && !$request->filled('slug')) {
            $data['slug'] .= '-'.time();
        }

        $features = $data['features'] ?? [];
        unset($data['features']);

        $package = Package::create($data);

        foreach ($features as $f) {
            if (empty($f['key']) || empty($f['label'])) continue;
            PackageFeature::create([
                'package_id' => $package->id,
                'feature_key' => $f['key'],
                'feature_label' => $f['label'],
                'value' => $f['value'] ?? null,
                'is_included' => true,
            ]);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', "Paket {$package->name} berhasil dibuat.");
    }

    public function edit(Package $package): View
    {
        $package->load('features');
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:packages,slug,'.$package->id],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'max_invitations' => ['required', 'integer', 'min:1'],
            'is_active' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'features' => ['nullable', 'array'],
            'features.*.key' => ['required', 'string', 'max:100'],
            'features.*.label' => ['required', 'string', 'max:255'],
            'features.*.value' => ['nullable', 'string', 'max:255'],
        ]);

        $features = $data['features'] ?? [];
        unset($data['features']);

        $package->update($data);

        $newKeys = collect($features)->pluck('key')->filter()->all();
        $package->features()->whereNotIn('feature_key', $newKeys)->delete();

        foreach ($features as $f) {
            if (empty($f['key']) || empty($f['label'])) continue;
            $package->features()->updateOrCreate(
                ['feature_key' => $f['key']],
                ['feature_label' => $f['label'], 'value' => $f['value'] ?? null, 'is_included' => true]
            );
        }

        return redirect()->route('admin.packages.index')
            ->with('success', "Paket {$package->name} berhasil diperbarui.");
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->subscriptions()->exists()) {
            return back()->withErrors(['error' => 'Paket tidak bisa dihapus karena sudah memiliki subscription.']);
        }

        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', "Paket {$package->name} berhasil dihapus.");
    }
}