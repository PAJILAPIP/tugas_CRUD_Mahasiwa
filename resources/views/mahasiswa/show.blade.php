@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <h2>Detail Mahasiswa</h2>

    <table style="width: 500px;">
        <tr><th>NIM</th><td>{{ $mahasiswa->nim }}</td></tr>
        <tr><th>Nama</th><td>{{ $mahasiswa->nama }}</td></tr>
        <tr><th>Jurusan</th><td>{{ $mahasiswa->jurusan }}</td></tr>
        <tr><th>Email</th><td>{{ $mahasiswa->email }}</td></tr>
        <tr><th>No HP</th><td>{{ $mahasiswa->no_hp ?? '-' }}</td></tr>
        <tr><th>Dibuat</th><td>{{ $mahasiswa->created_at->format('d M Y, H:i') }}</td></tr>
    </table>

    <br>
    <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning">Edit</a>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary">Kembali</a>
@endsection