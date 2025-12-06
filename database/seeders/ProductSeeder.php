<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Produk::create([
            'kode' => 'P001',
            'nama' => 'Item A',
            'harga' => 10000,
            'stok' => 100,
        ]);

        Produk::create([
            'kode' => 'P002',
            'nama' => 'Item B',
            'harga' => 5000,
            'stok' => 50,
        ]);
    }
}
