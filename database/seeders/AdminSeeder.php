<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'name' => 'PAC PAGAR NUSA KEMANG',
            'email' => 'pacpagarnusakemang@gmail.com',
            'password' => bcrypt('hasanmunadi123'),
            'phone' => null,
            'position' => 'Admin',
        ]);
    }
}
