<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::pluck('id', 'code');

        $users = [
            ['Иванов', 'Иван', 'Сергеевич', 'isivanov', 'admin'],
            ['Петров', 'Пётр', 'Алексеевич', 'papetrov', 'manager'],
            ['Сидорова', 'Анна', 'Дмитриевна', 'asidorova', 'user'],
            ['Кузнецова', 'Екатерина', 'Андреевна', 'ekuznetsova', 'manager'],
            ['Смирнов', 'Дмитрий', 'Владимирович', 'dsmirnov', 'user'],
            ['Попов', 'Алексей', 'Николаевич', 'apopov', 'admin'],
            ['Васильева', 'Ольга', 'Игоревна', 'ovasileva', 'user'],
            ['Соколов', 'Павел', 'Викторович', 'psokolov', 'manager'],
            ['Михайлова', 'Татьяна', 'Юрьевна', 'tmikhailova', 'user'],
            ['Новикова', 'Наталья', 'Сергеевна', 'nnovikova', 'manager'],
            ['Фёдоров', 'Андрей', 'Максимович', 'afedorov', 'admin'],
            ['Морозов', 'Сергей', 'Павлович', 'smorozov', 'user'],
            ['Волкова', 'Юлия', 'Александровна', 'jvolkova', 'manager'],
            ['Алексеев', 'Артём', 'Евгеньевич', 'aalekseev', 'user'],
            ['Лебедева', 'Ирина', 'Владимировна', 'ilebedeva', 'user'],
            ['Егоров', 'Никита', 'Денисович', 'negorov', 'manager'],
            ['Павлова', 'Елена', 'Петровна', 'epavlova', 'user'],
            ['Козлов', 'Роман', 'Олегович', 'rkozlov', 'admin'],
            ['Степанова', 'Виктория', 'Романовна', 'vstepanova', 'manager'],
            ['Николаев', 'Владимир', 'Иванович', 'vnikolaev', 'user'],
        ];

        foreach ($users as $i => [$last, $first, $middle, $login, $roleCode]) {
            User::updateOrCreate(
                ['login' => $login],
                [
                    'role_id'     => $roles[$roleCode],
                    'last_name'   => $last,
                    'first_name'  => $first,
                    'middle_name' => $middle,
                    'phone'       => '+7' . str_pad((string) (9000000000 + $i), 10, '0', STR_PAD_LEFT),
                    'email'       => $login . '@example.com',
                    'password'    => Hash::make('password'),
                ]
            );
        }
    }
}