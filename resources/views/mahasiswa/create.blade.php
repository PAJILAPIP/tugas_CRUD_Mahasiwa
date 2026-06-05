@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <h2>Tambah Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM">
            @error('nim') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama">
            @error('nama') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" value="{{ old('jurusan') }}" placeholder="Masukkan Jurusan">
            @error('jurusan') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>No HP <small>(opsional)</small></label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Masukkan No HP">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Kembali</a>
    </form>
@endsection