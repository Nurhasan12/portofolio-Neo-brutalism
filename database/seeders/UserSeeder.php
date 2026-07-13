<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'my@nurhasan.web.id'],
            [
                'name' => 'Nurhasan',
                'password' => Hash::make('nurhasan12'),
                'email_verified_at' => now(),
            ]
        );
    }
}
