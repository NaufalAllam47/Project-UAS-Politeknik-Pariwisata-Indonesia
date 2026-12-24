<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        User::firstOrCreate(
            ['email' => 'admin@poltekpar.ac.id'],
            [
                'name' => 'Administrator Kampus',
                'password' => $password,
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'humas@poltekpar.ac.id'],
            [
                'name' => 'Tim Humas Poltekpar Indonesia',
                'password' => $password,
                'role' => 'editor',
            ]
        );
    }
}
