<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Barber;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;

class BarbershopSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'is_admin' => true
        ]);
        // Create barbers
        Barber::create([
            'name' => 'أحمد محمد',
            'phone' => '0501234567',
            'email' => 'ahmed@barbershop.com',
            'specialties' => 'قصات كلاسيكية، تهذيب اللحية',
            'working_hours' => [
                'monday' => ['start' => '09:00', 'end' => '17:00'],
                'tuesday' => ['start' => '09:00', 'end' => '17:00'],
                'wednesday' => ['start' => '09:00', 'end' => '17:00'],
                'thursday' => ['start' => '09:00', 'end' => '17:00'],
                'friday' => ['start' => '09:00', 'end' => '18:00'],
                'saturday' => ['start' => '08:00', 'end' => '16:00']
            ]
        ]);

        Barber::create([
            'name' => 'محمد علي',
            'phone' => '0507654321',
            'email' => 'mohammed@barbershop.com',
            'specialties' => 'قصات عصرية، فيد وتدرج',
            'working_hours' => [
                'tuesday' => ['start' => '10:00', 'end' => '18:00'],
                'wednesday' => ['start' => '10:00', 'end' => '18:00'],
                'thursday' => ['start' => '10:00', 'end' => '18:00'],
                'friday' => ['start' => '10:00', 'end' => '19:00'],
                'saturday' => ['start' => '09:00', 'end' => '17:00'],
                'sunday' => ['start' => '10:00', 'end' => '15:00']
            ]
        ]);

        // Create services
        Service::create([
            'name' => 'قصة شعر كلاسيكية',
            'duration_minutes' => 30,
            'price' => 25.00,
            'description' => 'قصة شعر تقليدية بالمقص والماكينة'
        ]);

        Service::create([
            'name' => 'تهذيب اللحية',
            'duration_minutes' => 15,
            'price' => 15.00,
            'description' => 'تهذيب وتشذيب اللحية بشكل مهني'
        ]);

        Service::create([
            'name' => 'حلاقة بالمنشفة الساخنة',
            'duration_minutes' => 20,
            'price' => 20.00,
            'description' => 'حلاقة تقليدية بالمنشفة الساخنة'
        ]);

        Service::create([
            'name' => 'تصفيف الشعر',
            'duration_minutes' => 20,
            'price' => 18.00,
            'description' => 'تصفيف الشعر بمنتجات مميزة'
        ]);

        Service::create([
            'name' => 'قصة فيد',
            'duration_minutes' => 35,
            'price' => 30.00,
            'description' => 'قصة شعر عصرية بتدرج متقن'
        ]);
    }
}
