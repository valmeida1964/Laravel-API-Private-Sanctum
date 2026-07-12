<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'consumidor 1',
                'email' => 'consumidor1@gmail.com',
                'email_verified_at' => now(),
                'password' => bcrypt('abc123'),
                'abilities' => json_encode(['read']),
            ],
            [
                'name' => 'consumidor 2',
                'email' => 'consumidor2@gmail.com',
                'email_verified_at' => now(), 
                'password' => bcrypt('abc123'),
                'abilities' => json_encode(['read', 'write']),
            ],
            [
                'name' => 'consumidor 3',
                'email' => 'consumidor3@gmail.com',
                'email_verified_at' => now(),
                'password' => bcrypt('abc123'),
                'abilities' => json_encode(['read', 'write', 'delete']),
            ],
        ];

        foreach($users as $user) {
            User::create($user);
        }
    }
}
