@extends('layouts.app')
@section('title', 'Produk')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Produk</h4>
    <a href="{{ route('produk.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk..."></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Cari</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th><th class="text-end">Stok</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $i)
        <tr>
            <td>{{ $items->firstItem() + $loop->index }}</td>
            <td>{{ $i->nama_produk }}<div class="small text-muted">{{ $i->deskripsi }}</div></td>
            <td>{{ $i->kategori->nama_kategori ?? '-' }}</td>
            <td class="text-end">Rp {{ number_format($i->harga, 0, ',', '.') }}</td>
            <td class="text-end"><span class="badge bg-{{ $i->stok <= 5 ? 'danger' : 'success' }}">{{ $i->stok }}</span></td>
            <td class="text-end">
                <a href="{{ route('produk.edit', $i->id_produk) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('produk.destroy', $i->id_produk) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
