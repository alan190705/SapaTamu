<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\PackageFeature;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Free', 'slug' => 'free', 'price' => 0,
                'duration_days' => 30, 'max_invitations' => 1, 'sort_order' => 1,
                'description' => 'Coba gratis untuk 1 undangan.',
                'features' => [
                    ['feature_key' => 'gallery', 'feature_label' => 'Galeri Foto', 'value' => '5 foto'],
                    ['feature_key' => 'music', 'feature_label' => 'Musik', 'value' => '1 lagu'],
                    ['feature_key' => 'rsvp', 'feature_label' => 'RSVP', 'value' => 'Ya'],
                ],
            ],
            [
                'name' => 'Basic', 'slug' => 'basic', 'price' => 99000,
                'duration_days' => 90, 'max_invitations' => 2, 'sort_order' => 2,
                'description' => 'Paket dasar untuk 2 undangan.',
                'features' => [
                    ['feature_key' => 'gallery', 'feature_label' => 'Galeri Foto', 'value' => '20 foto'],
                    ['feature_key' => 'music', 'feature_label' => 'Musik', 'value' => '3 lagu'],
                    ['feature_key' => 'rsvp', 'feature_label' => 'RSVP', 'value' => 'Ya'],
                    ['feature_key' => 'custom_domain', 'feature_label' => 'Domain Kustom', 'value' => 'Tidak'],
                ],
            ],
            [
                'name' => 'Premium', 'slug' => 'premium', 'price' => 199000,
                'duration_days' => 180, 'max_invitations' => 5, 'sort_order' => 3,
                'description' => 'Paket premium untuk 5 undangan.',
                'features' => [
                    ['feature_key' => 'gallery', 'feature_label' => 'Galeri Foto', 'value' => 'Tak terbatas'],
                    ['feature_key' => 'music', 'feature_label' => 'Musik', 'value' => 'Tak terbatas'],
                    ['feature_key' => 'rsvp', 'feature_label' => 'RSVP', 'value' => 'Ya'],
                    ['feature_key' => 'custom_domain', 'feature_label' => 'Domain Kustom', 'value' => 'Ya'],
                ],
            ],
            [
                'name' => 'Exclusive', 'slug' => 'exclusive', 'price' => 399000,
                'duration_days' => 365, 'max_invitations' => 10, 'sort_order' => 4,
                'description' => 'Paket eksklusif untuk 10 undangan.',
                'features' => [
                    ['feature_key' => 'gallery', 'feature_label' => 'Galeri Foto', 'value' => 'Tak terbatas'],
                    ['feature_key' => 'music', 'feature_label' => 'Musik', 'value' => 'Tak terbatas'],
                    ['feature_key' => 'rsvp', 'feature_label' => 'RSVP', 'value' => 'Ya'],
                    ['feature_key' => 'custom_domain', 'feature_label' => 'Domain Kustom', 'value' => 'Ya'],
                    ['feature_key' => 'priority_support', 'feature_label' => 'Prioritas Support', 'value' => 'Ya'],
                ],
            ],
        ];

        foreach ($packages as $data) {
            $features = $data['features'];
            unset($data['features']);

            $package = Package::updateOrCreate(['slug' => $data['slug']], $data);

            foreach ($features as $f) {
                PackageFeature::updateOrCreate(
                    ['package_id' => $package->id, 'feature_key' => $f['feature_key']],
                    ['feature_label' => $f['feature_label'], 'value' => $f['value'] ?? null, 'is_included' => true]
                );
            }
        }
    }
}