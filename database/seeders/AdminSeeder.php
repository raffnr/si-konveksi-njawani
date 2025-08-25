<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin; // <-- Import model Admin
use Illuminate\Support\Facades\Hash; // <-- Import Hash untuk enkripsi password

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Admin::count() == 0) {
            Admin::create([
                'nama' => 'Rafi Naufal',
                'userName' => 'admin',
                'password' => Hash::make('admin'),
            ]);
        }
    }
}
