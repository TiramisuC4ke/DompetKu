<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CategorySeeder::class);

        $admin = new User(['name' => 'Admin DompetKu', 'email' => 'admin@dompetku.test', 'password' => 'password']);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->call(DemoSeeder::class);
    }
}
