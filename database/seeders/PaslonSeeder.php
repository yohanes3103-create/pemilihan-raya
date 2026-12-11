<?php

namespace Database\Seeders;

use App\Models\Paslon;
use Illuminate\Database\Seeder;

class PaslonSeeder extends Seeder
{
    public function run(): void
    {
        Paslon::firstOrCreate(['nomor' => 1], ['nama' => 'Paslon 1']);
        Paslon::firstOrCreate(['nomor' => 2], ['nama' => 'Paslon 2']);
    }
}
