@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3 mb-4">
    @foreach([
        ['Transaksi Hari Ini', $transaksiHariIni, 'primary'],
        ['Omzet Hari Ini', 'Rp '.number_format($omzetHariIni, 0, ',', '.'), 'success'],
        ['Jumlah Produk', $jumlahProduk, 'info'],
        ['Jumlah Pelanggan', $jumlahPelanggan, 'secondary'],
    ] as [$label, $val, $color])
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="text-muted small">{{ $label }}</div>
                <div class="fs-4 fw-semibold text-{{ $color }}">{{ $val }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Transaksi Terakhir</div>
            <div class="table-responsive"><table class="table table-sm mb-0 align-middle">
                <thead><tr><th>#</th><th>Tanggal</th><th>Pelanggan</th><th>Kasir</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                @forelse($terakhir as $p)
                    <tr>
                        <td><a href="{{ route('penjualan.show', $p->id_penjualan) }}">{{ $p->id_penjualan }}</a></td>
                        <td>{{ $p->tanggal->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->pelanggan->nama ?? 'Umum' }}</td>
                        <td>{{ $p->user->nama ?? '-' }}</td>
                        <td class="text-end">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Stok Menipis (&le; 5)</div>
            <ul class="list-group list-group-flush">
                @forelse($stokMenipis as $p)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $p->nama_produk }}</span>
                        <span class="badge bg-{{ $p->stok == 0 ? 'danger' : 'warning text-dark' }}">{{ $p->stok }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Semua stok aman.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
