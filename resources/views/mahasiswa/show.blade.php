@extends('layouts.app')
@section('title', $mahasiswa->nama)
@section('content')
@if(session('sukses'))
    <div class="alert alert-sukses" role="alert">
        {{ session('sukses') }}
    </div>
@endif
<h1>{{ $mahasiswa->nama }}</h1>


<dl>
    <dt>NIM</dt>
    <dd>{{ $mahasiswa->nim }}</dd>
    <dt>Angkatan</dt>
    <dd>{{ $mahasiswa->angkatan ?? '-' }}</dd>
    <dt>Status</dt>
    <dd>{{ $mahasiswa->status }}</dd>
    <dt>Program Studi</dt>
    <dd>{{ $mahasiswa->programStudi->prodi }} (Ketua: {{ $mahasiswa->programStudi->ketua_prodi }})</dd>
    <dt>IPK</dt>
    <dd>{{ $mahasiswa->ipk ?? '-' }}</dd>
    <dt>KRS pertama</dt>
    <dd>{{ $mahasiswa->krsPertama?->kode_mk ?? 'Belum mengambil KRS' }}</dd>
</dl>

<h2>Mata Kuliah yang Diambil</h2>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>SKS</th>
            <th>Nilai</th>
            <th>Huruf</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mahasiswa->matkuls as $mk)
        <tr>
            <td>{{ $mk->kode_mk }}</td>
            <td>{{ $mk->nama_mk }}</td>
            <td>{{ $mk->sks }}</td>
            <td>{{ $mk->pivot->nilai ?? '-' }}</td>
            <td>{{ $mk->pivot->huruf }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Belum mengambil mata kuliah.</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="2">Total SKS</th>
            <th>{{ $mahasiswa->matkuls->sum('sks') }}</th>
            <th colspan="2"></th>
        </tr>
    </tfoot>
</table>

<p><a href="/mahasiswa">&larr; Kembali ke daftar</a></p>

<h2>UKM yang Diikuti</h2>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama UKM</th>
            <th>Jabatan</th>
            <th>Bergabung</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mahasiswa->ukm as $u)
        <tr>
            <td>{{ $u->kode }}</td>
            <td>{{ $u->nama }}</td>
            <td>{{ $u->pivot->jabatan }}</td>
            <td>{{ \Carbon\Carbon::parse($u->pivot->bergabung_pada)->format('d/m/Y') }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Belum bergabung di UKM mana pun.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection