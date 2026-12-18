<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Penjualan::whereDate('tanggal', today());

        return view('dashboard', [
            'jumlahProduk'    => Produk::count(),
            'jumlahPelanggan' => Pelanggan::count(),
            'transaksiHariIni' => (clone $hariIni)->count(),
            'omzetHariIni'    => (clone $hariIni)->sum('total_harga'),
            'stokMenipis'     => Produk::where('stok', '<=', 5)->orderBy('stok')->limit(10)->get(),
            'terakhir'        => Penjualan::with(['user', 'pelanggan'])->orderByDesc('id_penjualan')->limit(5)->get(),
        ]);
    }
}
