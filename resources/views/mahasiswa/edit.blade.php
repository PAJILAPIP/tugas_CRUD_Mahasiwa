@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <h2>Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
            @error('nim') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ old('nama', $mahasiswa->nama) }}">
            @error('nama') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Jurusan</label>
            <input type="text" name="jurusan" value="{{ old('jurusan', $mahasiswa->jurusan) }}">
            @error('jurusan') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
            <label>No HP <small>(opsional)</small></label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $mahasiswa->no_hp) }}">
        </div>

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Kembali</a>
    </form>
@endsection