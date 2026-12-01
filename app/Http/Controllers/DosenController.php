<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DosenController extends Controller
{
    // Menampilkan daftar dosen pengampu mata kuliah
    public function index()
    {
        $daftar_dosen = [
            ['nidn' => '0401018901', 'nama' => 'Edvin Ramadhan S.kom.,M.T.', 'mata_kuliah' => 'Basis Data', 'sks' => 3],
            ['nidn' => '0411027502', 'nama' => 'Fatan Kasyidi S.kom.,M.T.', 'mata_kuliah' => 'Pemrograman Web Lanjut', 'sks' => 3],
            ['nidn' => '0408038803', 'nama' => 'Dr.,Asep Najmurrokhman S.T.,M.T.', 'mata_kuliah' => 'Komunikasi Data', 'sks' => 2],
            ['nidn' => '0123932100', 'nama' => 'Dr., Melina, S.Si., M.Si.', 'mata_kuliah' => 'Aljabar Linear', 'sks' => 3]
        ];

        return view('dosen.index', compact('daftar_dosen'));
    }

    // Menampilkan form tambah dosen
    public function create()
    {
        return view('dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn' => 'required|numeric',
            'nama' => 'required|string|max:100',
            'mata_kuliah' => 'required',
        ]);

        return redirect()->route('dosen.index')
            ->with('success', 'Data dosen ' . $request->nama . ' berhasil disimpan!');
    }
}