<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            ['name' => 'admin', 'description' => 'Memiliki semua akses'],
            ['name' => 'user', 'description' => 'Hanya dapat akses home'],
        ]);
    }
}
