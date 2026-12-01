@extends('layouts.app')

@section('title', 'Tambah Data Dosen')

@section('content')
<div class="container">
    <h3>Tambah Data Dosen Pengampu</h3>

    <form action="{{ route('dosen.store') }}" method="POST">
        @csrf

        <p>
            <label for="nidn"><strong>NIDN:</strong></label><br>
            <input type="text" id="nidn" name="nidn" value="{{ old('nidn') }}" placeholder="Contoh: 0401018901" style="width: 300px;">
            @error('nidn')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <label for="nama"><strong>Nama Lengkap & Gelar:</strong></label><br>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Dr. Rina Kusumawati, M.Kom." style="width: 300px;">
            @error('nama')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <label for="mata_kuliah"><strong>Mata Kuliah Pengampu:</strong></label><br>
            <input type="text" id="mata_kuliah" name="mata_kuliah" value="{{ old('mata_kuliah') }}" placeholder="Contoh: Pemrograman Web Lanjut" style="width: 300px;">
            @error('mata_kuliah')
                <br><small style="color: red;">{{ $message }}</small>
            @enderror
        </p>

        <p>
            <button type="submit" style="padding: 5px 15px; cursor: pointer;">Simpan</button>
            <a href="{{ route('dosen.index') }}" style="margin-left: 10px;">Batal</a>
        </p>
    </form>
</div>
@endsection