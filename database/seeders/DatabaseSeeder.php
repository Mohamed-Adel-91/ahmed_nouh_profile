<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'first_name' => 'Ahmed',
            'last_name' => 'Nouh',
            'email' => env('ADMIN_EMAIL'),
            'password' => env('ADMIN_PASSWORD'),
            'mobile' => '01067000662',
            'profile_picture' => 'images/profile.png',
        ]);

        $this->call([
            SettingsTableSeeder::class,
        ]);
    }
}
