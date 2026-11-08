@extends('layouts.app')

@section('title', 'Daftar Dosen')

@section('content')
    <h1>Daftar Dosen</h1>

    <x-alert tipe="bahaya">Data dosen bersifat contoh.</x-alert>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama Dosen</th><th>Jumlah MK</th>
                <th>Total SKS</th><th>Mata Kuliah yang Diampu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dosens as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->dosen }}</td>
                    <td>{{ $d->jumlah_mk }}</td>
                    <td>{{ $d->total_sks }}</td>
                    <td>{{ $d->daftar_mk }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data dosen.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
