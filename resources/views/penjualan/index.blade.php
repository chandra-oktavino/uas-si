@extends('layouts.app')
@section('title', 'Riwayat Penjualan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Riwayat Penjualan</h4>
    <a href="{{ route('penjualan.create') }}" class="btn btn-primary">+ Transaksi Baru</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-auto"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control"></div>
    <div class="col-auto"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button>
        <a href="{{ route('penjualan.index') }}" class="btn btn-link">Reset</a></div>
</form>
<div class="alert alert-info py-2">Total penjualan (sesuai filter): <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Tanggal</th><th>Pelanggan</th><th>Kasir</th><th class="text-end">Total</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $p)
        <tr>
            <td>{{ $p->id_penjualan }}</td>
            <td>{{ $p->tanggal->format('d/m/Y H:i') }}</td>
            <td>{{ $p->pelanggan->nama ?? 'Umum' }}</td>
            <td>{{ $p->user->nama ?? '-' }}</td>
            <td class="text-end">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
            <td class="text-end">
                <a href="{{ route('penjualan.show', $p->id_penjualan) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                @if(auth()->user()->isAdmin())
                <form method="POST" action="{{ route('penjualan.destroy', $p->id_penjualan) }}" class="d-inline" onsubmit="return confirm('Hapus transaksi ini? Stok produk akan dikembalikan.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
