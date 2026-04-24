<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin',
            'email_verified_at' => now(),
        ]);
        Customer::create([
            'nama_pembeli' => 'Pelanggan Umum',
            'telepon' => '08123456789',
            'alamat' => 'Jl. Merdeka No. 1'
        ]);

        Customer::create([
            'nama_pembeli' => 'Budi Sudarsono',
            'telepon' => null, 
            'alamat' => null
        ]);

        Product::create([
            'nama_barang' => 'Kopi Tubruk',
            'stok' => 50,
            'harga_jual' => 15000
        ]);

        Product::create([
            'nama_barang' => 'Susu Jahe',
            'stok' => 30,
            'harga_jual' => 10000
        ]);

        Product::create([
            'nama_barang' => 'Roti Bakar',
            'stok' => 20,
            'harga_jual' => 20000
        ]);
    }
}
