@extends('layouts.app')
@section('title', 'Struk #'.$penjualan->id_penjualan)
@section('content')
<div class="card shadow-sm mx-auto" style="max-width:640px"><div class="card-body">
    <div class="text-center mb-3">
        <h5 class="mb-0">Toko Penjualan</h5>
        <div class="text-muted small">Struk Transaksi #{{ $penjualan->id_penjualan }}</div>
    </div>
    <div class="small mb-3">
        <div>Tanggal : {{ $penjualan->tanggal->format('d/m/Y H:i') }}</div>
        <div>Kasir : {{ $penjualan->user->nama ?? '-' }}</div>
        <div>Pelanggan : {{ $penjualan->pelanggan->nama ?? 'Umum' }}</div>
    </div>
    <table class="table table-sm">
        <thead><tr><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Qty</th><th class="text-end">Subtotal</th></tr></thead>
        <tbody>
        @foreach($penjualan->details as $d)
            <tr>
                <td>{{ $d->produk->nama_produk ?? '-' }}</td>
                <td class="text-end">{{ number_format($d->harga, 0, ',', '.') }}</td>
                <td class="text-end">{{ $d->jumlah }}</td>
                <td class="text-end">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="3" class="text-end">Total</th><th class="text-end">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</th></tr>
            <tr><td colspan="3" class="text-end">Bayar</td><td class="text-end">Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td></tr>
            <tr><td colspan="3" class="text-end">Kembalian</td><td class="text-end">Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>
    <div class="text-center text-muted small mb-3">Terima kasih atas kunjungan Anda</div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary">Cetak</button>
        <a href="{{ route('penjualan.create') }}" class="btn btn-primary">Transaksi Baru</a>
        <a href="{{ route('penjualan.index') }}" class="btn btn-link">Riwayat</a>
    </div>
</div></div>
@endsection
