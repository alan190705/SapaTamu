<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndAdminSeeder::class,
            PackageSeeder::class,
            PaymentMethodSeeder::class,
        ]);

                $this->call([
            RoleAndAdminSeeder::class,
            PackageSeeder::class,
            PaymentMethodSeeder::class,
            SiteSettingSeeder::class,
        ]);
    }
    
}