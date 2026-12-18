@extends('layouts.app')
@section('title', $item ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('content')
<h4 class="mb-3">{{ $item ? 'Edit' : 'Tambah' }} Pengguna</h4>
<div class="card shadow-sm" style="max-width:560px"><div class="card-body">
    <form method="POST" action="{{ $item ? route('users.update', $item->id_user) : route('users.store') }}">
        @csrf @if($item) @method('PUT') @endif
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" name="username" value="{{ old('username', $item->username ?? '') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password {{ $item ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input type="password" name="password" class="form-control" {{ $item ? '' : 'required' }} minlength="6">
        </div>
        <div class="mb-3">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                @foreach(['kasir', 'admin'] as $r)
                    <option value="{{ $r }}" @selected(old('role', $item->role ?? 'kasir') === $r)>{{ ucfirst($r) }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('users.index') }}" class="btn btn-link">Batal</a>
    </form>
</div></div>
@endsection
