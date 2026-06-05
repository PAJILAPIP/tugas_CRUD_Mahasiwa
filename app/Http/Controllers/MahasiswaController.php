<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan daftar seluruh mahasiswa
    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    // Menampilkan form tambah mahasiswa
    public function create()
    {
        return view('mahasiswa.create');
    }

    // Menyimpan data mahasiswa baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nim'     => 'required|unique:mahasiswas,nim',
            'nama'    => 'required',
            'jurusan' => 'required',
            'email'   => 'required|email|unique:mahasiswas,email',
            'no_hp'   => 'nullable',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // Menampilkan detail satu mahasiswa
    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    // Menampilkan form edit mahasiswa
    public function edit(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    // Menyimpan perubahan data mahasiswa ke database
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim'     => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama'    => 'required',
            'jurusan' => 'required',
            'email'   => 'required|email|unique:mahasiswas,email,' . $mahasiswa->id,
            'no_hp'   => 'nullable',
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    // Menghapus data mahasiswa dari database
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')
                         ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}