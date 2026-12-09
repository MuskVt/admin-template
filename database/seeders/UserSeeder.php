<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Superadmin',
                'email' => 'Superadmin@gmail.com',
                'role' => 'Superadmin',
            ],

            [
                'name' => 'Admin',
                'email' => 'Admin@gmail.com',
                'role' => 'Admin',
            ],
        ];

        foreach($users as $user ){
            User::factory()->create([
                'name' =>$user['name'],
                'email' =>$user['email'],
                'role' => $user['role'],
            ]);
        }
    }
}
