<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['phone' => '+963912345678'],
            [
                'name' => 'Library Owner',
                'password' => '12345678',
                'role' => 'owner',
                'address' => 'Damascus',
                'phone_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['phone' => '+963922222222'],
            [
                'name' => 'Test Borrower',
                'password' => '12345678',
                'role' => 'borrower',
                'wallet_balance' => 50000,
                'address' => 'Damascus',
                'phone_verified_at' => now(),
            ]
        );
    }
}