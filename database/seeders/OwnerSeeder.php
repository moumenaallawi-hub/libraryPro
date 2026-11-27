<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class OwnerSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['phone' => '0912345678'],
            [
                'name' => 'Library Owner',
                'password' => '12345678',
                'role' => 'owner',
                'address' => 'Damascus',
            ]
        );

        User::updateOrCreate(
            ['phone' => '0922222222'],
            [
                'name' => 'Test Borrower',
                'password' => '12345678',
                'role' => 'borrower',
                'address' => 'Damascus',
            ]
        );
    }
}