<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['code' => 'admin',   'name' => 'Администратор'],
            ['code' => 'manager', 'name' => 'Менеджер'],
            ['code' => 'user',    'name' => 'Авторизованный пользователь'],
        ];
        foreach ($roles as $role) {
            Role::updateOrCreate(['code' => $role['code']], $role);
        }
    }
}