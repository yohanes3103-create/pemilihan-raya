<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'yohanes3103@gmail.com'],
            [
                'name' => 'Admin Misdinar',
                'password' => Hash::make('ZIAREK'),
            ]
        );
    }
}