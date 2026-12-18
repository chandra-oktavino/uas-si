@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Kategori</h4>
    <a href="{{ route('kategori.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Nama Kategori</th><th>Jumlah Produk</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $i)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $i->nama_kategori }}</td>
            <td>{{ $i->produk_count }}</td>
            <td class="text-end">
                <a href="{{ route('kategori.edit', $i->id_kategori) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('kategori.destroy', $i->id_kategori) }}" class="d-inline" onsubmit="return confirm('Hapus kategori ini? Produk di dalamnya akan menjadi tanpa kategori.')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
