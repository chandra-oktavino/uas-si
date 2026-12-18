<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['nama' => 'Administrator', 'username' => 'admin', 'password' => 'admin123', 'role' => 'admin']);
        User::create(['nama' => 'Kasir Satu', 'username' => 'kasir', 'password' => 'kasir123', 'role' => 'kasir']);

        $makanan = Kategori::create(['nama_kategori' => 'Makanan']);
        $minuman = Kategori::create(['nama_kategori' => 'Minuman']);
        $atk     = Kategori::create(['nama_kategori' => 'Alat Tulis']);

        Produk::create(['id_kategori' => $makanan->id_kategori, 'nama_produk' => 'Roti Tawar', 'harga' => 15000, 'stok' => 30, 'deskripsi' => 'Roti tawar 400 gr']);
        Produk::create(['id_kategori' => $makanan->id_kategori, 'nama_produk' => 'Mie Instan Goreng', 'harga' => 3500, 'stok' => 100, 'deskripsi' => null]);
        Produk::create(['id_kategori' => $minuman->id_kategori, 'nama_produk' => 'Air Mineral 600 ml', 'harga' => 4000, 'stok' => 80, 'deskripsi' => null]);
        Produk::create(['id_kategori' => $minuman->id_kategori, 'nama_produk' => 'Teh Botol', 'harga' => 6000, 'stok' => 4, 'deskripsi' => 'Stok sengaja sedikit untuk tes peringatan']);
        Produk::create(['id_kategori' => $atk->id_kategori, 'nama_produk' => 'Buku Tulis 38 Lembar', 'harga' => 5000, 'stok' => 50, 'deskripsi' => null]);
        Produk::create(['id_kategori' => $atk->id_kategori, 'nama_produk' => 'Pulpen Hitam', 'harga' => 3000, 'stok' => 60, 'deskripsi' => null]);

        Pelanggan::create(['nama' => 'Budi Santoso', 'alamat' => 'Jl. Mawar No. 1, Surabaya', 'no_hp' => '081234567890']);
        Pelanggan::create(['nama' => 'Siti Aminah', 'alamat' => 'Jl. Melati No. 5, Sidoarjo', 'no_hp' => '085612345678']);
    }
}
