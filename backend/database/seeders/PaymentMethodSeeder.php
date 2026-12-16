<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::updateOrCreate(
            ['code' => 'manual_transfer'],
            [
                'name' => 'Transfer Manual',
                'type' => 'manual',
                'is_active' => true,
                'config' => [
                    'bank_name' => 'BCA',
                    'account_number' => '1234567890',
                    'account_holder' => 'SapaTamu',
                ],
            ]
        );

        PaymentMethod::updateOrCreate(
            ['code' => 'midtrans'],
            [
                'name' => 'Midtrans',
                'type' => 'gateway',
                'is_active' => false,
                'config' => ['server_key' => '', 'client_key' => ''],
            ]
        );
    }
}