<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Konsumen;
use Illuminate\Support\Facades\Hash;

class KonsumenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Konsumen::count() == 0) {
            Konsumen::create([
                'nama' => 'Darwin Nunez',
                'email' => 'darwinnunez9@gmail.com',
                'password' => Hash::make('darwizzy265'),
                'no_telepon' => '081234567890',
            ]);
        }
    }
}
