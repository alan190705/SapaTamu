<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Klasik', 'Romantis', 'Modern', 'Rustic', 'Minimalis', 'Mewah'];
        $catCols = array_flip(Schema::getColumnListing('template_categories'));
        $catIds = [];

        foreach ($categories as $name) {
            $slug = Str::slug($name);
            $row = array_intersect_key([
                'name'       => $name,
                'slug'       => $slug,
                'is_active'  => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ], $catCols);

            $match = isset($catCols['slug']) ? ['slug' => $slug] : ['name' => $name];
            DB::table('template_categories')->updateOrInsert($match, $row);
            $catIds[$name] = DB::table('template_categories')->where($match)->value('id');
        }

        $templates = [
            ['Emerald Garden', 'Klasik',    'Nuansa hijau zamrud dengan aksen emas yang hangat dan elegan.',         'templates.emerald-garden', false],
            ['Rose Blush',      'Romantis',  'Warna merah muda lembut dengan sentuhan bunga yang manis.',             'templates.rose-blush',     false],
            ['Midnight Gold',   'Modern',    'Biru malam pekat berpadu emas, tampil tegas dan berkelas.',             'templates.midnight-gold',  false],
            ['Rustic Olive',    'Rustic',    'Tema hangat bernuansa alam, cocok untuk pernikahan outdoor.',           'templates.rustic-olive',   false],
            ['Pure Minimal',    'Minimalis', 'Ivory editorial yang bersih dan lega, fokus pada nama mempelai.',        'templates.pure-minimal',   false],
            ['Royal Burgundy',  'Mewah',     'Merah anggur dengan ornamen emas untuk kesan megah.',                   'templates.royal-burgundy', false],
        ];

        $tplCols = array_flip(Schema::getColumnListing('templates'));

        foreach ($templates as [$name, $category, $description, $viewPath, $premium]) {
            $slug = Str::slug($name);
            $row = array_intersect_key([
                'template_category_id' => $catIds[$category] ?? null,
                'name'                 => $name,
                'slug'                 => $slug,
                'description'          => $description,
                'preview_image'        => null,
                'view_path'            => $viewPath,
                'is_premium'           => $premium ? 1 : 0,
                'is_active'            => 1,
                'created_at'           => now(),
                'updated_at'           => now(),
            ], $tplCols);

            DB::table('templates')->updateOrInsert(['slug' => $slug], $row);
        }
    }
}
