<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Somchai Trader', 'email' => 'somchai@example.com', 'kyc_status' => 'verified'],
            ['name' => 'Suda Wongsri', 'email' => 'suda@example.com', 'kyc_status' => 'verified'],
            ['name' => 'Anon Newbie', 'email' => 'anon@example.com', 'kyc_status' => 'pending'],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'phone' => '08' . rand(10000000, 99999999),
                    'password' => Hash::make('password'),
                    'kyc_status' => $user['kyc_status'],
                ]
            );
        }
    }
}
