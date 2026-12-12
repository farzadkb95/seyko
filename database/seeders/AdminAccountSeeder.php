<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminAccountSeeder extends Seeder
{
    public function run(): void
    {
        $mobile = (string) config('app.admin_mobile');
        $password = (string) config('app.admin_password');

        if ($mobile === '' || $password === '') {
            throw new RuntimeException('Set SEYCO_ADMIN_MOBILE and SEYCO_ADMIN_PASSWORD in .env before seeding the admin account.');
        }

        $admin = User::firstOrNew(['mobile' => $mobile]);
        $admin->name = $admin->name ?: 'مدیر سیکو';
        $admin->password = $password;
        $admin->forceFill(['role' => 'admin'])->save();
    }
}
