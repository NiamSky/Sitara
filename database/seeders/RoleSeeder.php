<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::insert([
            ['name' => 'admin', 'description' => 'Administrator full access'],
            ['name' => 'editor', 'description' => 'Can edit content'],
            ['name' => 'user', 'description' => 'Regular user'],
        ]);
    }
}
