@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Pelanggan</h4>
    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah</a>
</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama pelanggan..."></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Cari</button></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table mb-0 align-middle">
    <thead><tr><th>#</th><th>Nama</th><th>Alamat</th><th>No. HP</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse($items as $i)
        <tr>
            <td>{{ $items->firstItem() + $loop->index }}</td>
            <td>{{ $i->nama }}</td>
            <td>{{ $i->alamat }}</td>
            <td>{{ $i->no_hp }}</td>
            <td class="text-end">
                <a href="{{ route('pelanggan.edit', $i->id_pelanggan) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                <form method="POST" action="{{ route('pelanggan.destroy', $i->id_pelanggan) }}" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection
