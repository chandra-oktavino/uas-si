@extends('layouts.app')
@section('title', $item ? 'Edit Produk' : 'Tambah Produk')
@section('content')
<h4 class="mb-3">{{ $item ? 'Edit' : 'Tambah' }} Produk</h4>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
    <form method="POST" action="{{ $item ? route('produk.update', $item->id_produk) : route('produk.store') }}">
        @csrf @if($item) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk', $item->nama_produk ?? '') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="id_kategori" class="form-select">
                <option value="">- Tanpa kategori -</option>
                @foreach($kategori as $k)
                    <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $item->id_kategori ?? '') == $k->id_kategori)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" step="any" min="0" name="harga" value="{{ old('harga', $item ? (float) $item->harga : '') }}" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" min="0" name="stok" value="{{ old('stok', $item->stok ?? 0) }}" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection
