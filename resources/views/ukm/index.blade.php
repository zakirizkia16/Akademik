@extends('layouts.app')
@section('title', 'Daftar UKM')
@section('content')
<h1>Daftar UKM</h1>

<form class="cari" method="GET" action="/ukm">
    <select name="kategori">
        <option value="">Semua kategori</option>
        @foreach ($daftarKategori as $k)
        <option value="{{ $k }}" @selected($kategori==$k)>{{ $k }}</option>
        @endforeach
    </select>
    <button type="submit">Cari</button>
    <a href="/ukm">Reset</a>
</form>

<p>Menampilkan {{ $ukms->firstItem() ?? 0 }}–{{ $ukms->lastItem() ?? 0 }} dari {{ $ukms->total() }} UKM.</p>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Anggota</th>
            <th>Ketua</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($ukms as $ukm)
        <tr>
            <td><a href="/ukm/{{ $ukm->kode }}">{{ $ukm->kode }}</a></td>
            <td>{{ $ukm->nama }}</td>
            <td>{{ $ukm->kategori }}</td>
            <td>{{ $ukm->anggota_count }}</td>
            <td>{{ $ukm->anggota->first()?->nama ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Tidak ada UKM pada kategori ini.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $ukms->links() }}
@endsection