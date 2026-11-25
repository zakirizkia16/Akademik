@extends('layouts.app')
@section('title', 'Daftar Mahasiswa')
@section('content')
<h1>Daftar Mahasiswa</h1>

<p><a href="/mahasiswa/tambah">+ Tambah mahasiswa</a> &middot; <a href="/cek-nim">Cek NIM</a></p>

<form class="cari" method="GET" action="/mahasiswa">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama...">
    <select name="prodi">
        <option value="">Semua prodi</option>
        @foreach ($prodis as $p)
        <option value="{{ $p->prodi }}" @selected($prodi==$p->prodi)>{{ $p->prodi }}</option>
        @endforeach
    </select>
    <button type="submit">Cari</button>
    <a href="/mahasiswa">Reset</a>
</form>

<p>Menampilkan {{ $mahasiswas->firstItem() ?? 0 }}–{{ $mahasiswas->lastItem() ?? 0 }} dari {{ $mahasiswas->total() }} mahasiswa.</p>

<table>
    <thead>
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Angkatan</th>
            <th>Prodi</th>
            <th>Ketua Prodi</th>
            <th>Jumlah Matkul</th>
            <th>Rata-rata</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($mahasiswas as $m)
        <tr>
            <td><a href="/mahasiswa/{{ $m->nim }}">{{ $m->nim }}</a></td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->angkatan ?? '-' }}</td>
            <td>{{ $m->prodi }}</td>
            <td>{{ $m->programStudi?->ketua_prodi ?? '-' }}</td>
            <td>{{ $m->matkuls_count }}</td>
            <td>{{ $m->rata_nilai !== null ? number_format($m->rata_nilai, 1) : '-' }}</td>
            <td class="aksi">
                <a href="/mahasiswa/{{ $m->nim }}/ubah">Ubah</a>
                <form method="POST" action="/mahasiswa/{{ $m->nim }}" data-tanya="Hapus {{ $m->nama }}?" onsubmit="return confirm(this.dataset.tanya)">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="hapus">Hapus</button>
                </form>
            </td>


        </tr>
        @empty
        <tr>
            <td colspan="8">Tidak ada mahasiswa yang cocok.</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $mahasiswas->links() }}

@endsection