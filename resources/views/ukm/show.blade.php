@extends('layouts.app')
@section('title', $ukm->nama)
@section('content')
<h1>{{ $ukm->nama }}</h1>
<p>{{ $ukm->kode }} · {{ $ukm->kategori }} · berdiri {{ $ukm->tahun_berdiri }}</p>

<table>
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Jabatan</th>
            <th>Bergabung</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($ukm->anggota as $a)
        <tr>
            <td><a href="/mahasiswa{nim}/">{{ $a->nim }}</a></td>
            <td>{{ $a->nama }}</td>
            <td>{{ $a->programStudi->prodi }}</td>
            <td><x-badge :warna="$a->pivot->jabatan === 'ketua' ? 'hijau' : 'biru'">
                    {{ $a->pivot->jabatan }}
                </x-badge></td>
            <td>{{ \Carbon\Carbon::parse($a->pivot->bergabung_pada)->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection