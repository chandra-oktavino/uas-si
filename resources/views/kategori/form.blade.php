@extends('layouts.app')
@section('title', $item ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
<h4 class="mb-3">{{ $item ? 'Edit' : 'Tambah' }} Kategori</h4>
<div class="card shadow-sm" style="max-width:560px"><div class="card-body">
    <form method="POST" action="{{ $item ? route('kategori.update', $item->id_kategori) : route('kategori.store') }}">
        @csrf @if($item) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $item->nama_kategori ?? '') }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection
