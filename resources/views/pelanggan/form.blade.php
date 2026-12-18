@extends('layouts.app')
@section('title', $item ? 'Edit Pelanggan' : 'Tambah Pelanggan')
@section('content')
<h4 class="mb-3">{{ $item ? 'Edit' : 'Tambah' }} Pelanggan</h4>
<div class="card shadow-sm" style="max-width:640px"><div class="card-body">
    <form method="POST" action="{{ $item ? route('pelanggan.update', $item->id_pelanggan) : route('pelanggan.store') }}">
        @csrf @if($item) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $item->no_hp ?? '') }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" rows="3" class="form-control">{{ old('alamat', $item->alamat ?? '') }}</textarea>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('pelanggan.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection
