<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'site_name' => 'صالون الملك للحلاقة',
            'site_description' => 'خدمات حلاقة مهنية ومتميزة',
            'about_text' => 'نقدم أفضل خدمات الحلاقة والعناية بالشعر واللحية في بيئة عصرية ومريحة',
            'working_hours' => 'السبت - الخميس: 9:00 ص - 6:00 م | الجمعة: 2:00 م - 8:00 م',
            'phone' => '+9647506546544',
            'email' => 'info@robotbarbershop.com',
            'address' => 'دهوك , العراق',
            'facebook' => 'https://facebook.com/robotbarbershop',
            'instagram' => 'https://instagram.com/robotbarbershop',
            'twitter' => 'https://twitter.com/robotbarbershop',
            'show_gallery' => '1'
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}