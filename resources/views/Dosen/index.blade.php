@extends('layouts.app')

@section('title', 'Daftar Dosen')

@section('content')
<h3>Dosen Pengampu Mata Kuliah</h3>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <tr bgcolor="#E2E8F0">
        <th>No</th>
        <th>NIDN</th>
        <th>Nama Dosen</th>
        <th>Mata Kuliah</th>
        <th>SKS</th>
    </tr>
    @forelse ($daftar_dosen as $index => $dosen)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $dosen['nidn'] }}</td>
        <td>{{ $dosen['nama'] }}</td>
        <td>{{ $dosen['mata_kuliah'] }}</td>
        <td>{{ $dosen['sks'] }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="5" align="center">Tidak ada data dosen.</td>
    </tr>
    @endforelse
</table>
@endsection