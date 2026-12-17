<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_name' => 'SapaTamu',
            'site_tagline' => 'Undangan Pernikahan Digital',
            'site_description' => 'Platform SaaS untuk membuat, mengelola, dan mempublikasikan undangan pernikahan digital.',
            'contact_email' => 'hello@sapatamu.test',
            'contact_phone' => '',
            'facebook_url' => '',
            'instagram_url' => '',
            'whatsapp_number' => '',
            'footer_text' => '© SapaTamu. All rights reserved.',
            'invitation_price' => '99000',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::set($key, $value);
        }
    }
}