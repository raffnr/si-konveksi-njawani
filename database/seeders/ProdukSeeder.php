<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        if (Produk::count() == 0) {
            
            $admin = Admin::first();

           
            if ($admin) {
                Produk::create([
                    'id_produk' => 'P001',
                    'id_admin' => $admin->id_admin,
                    'nama_produk' => 'Kaos',
                    'harga' => 30000,
                ]);

                Produk::create([
                    'id_produk' => 'P002',
                    'id_admin' => $admin->id_admin,
                    'nama_produk' => 'Jersey',
                    'harga' => 50000,
                ]);

                Produk::create([
                    'id_produk' => 'P003',
                    'id_admin' => $admin->id_admin,
                    'nama_produk' => 'Kemeja Lengan Pendek',
                    'harga' => 55000,
                ]);

                Produk::create([
                    'id_produk' => 'P004',
                    'id_admin' => $admin->id_admin,
                    'nama_produk' => 'Sweater',
                    'harga' => 70000,
                ]);
            }
        }
    }
}
