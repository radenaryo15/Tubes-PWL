@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')

    <h3>Form Tambah Data Mahasiswa</h3>

    <form action="{{ route('mahasiswa.store') }}" method="POST">

        @csrf

        <label for="nim">NIM</label><br>
        <input type="text" name="nim" id="nim"
            value="{{ old('nim') }}" required>
        <br><br>

        <label for="nama">Nama Lengkap</label><br>
        <input type="text" name="nama" id="nama"
            value="{{ old('nama') }}" required>
        <br><br>

        <label for="jurusan">Program Studi</label><br>

        <select name="jurusan" id="jurusan" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="Informatika">Informatika</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
            <option value="Manajemen">Manajemen</option>
            <option value="Ilmu Pemerintahan">Ilmu Pemerintahan</option>
        </select>

        <br><br>

        <button type="submit">Simpan Data</button>

    </form>

@endsection