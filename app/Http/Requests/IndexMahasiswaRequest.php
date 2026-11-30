<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IndexMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q'        => ['nullable', 'string', 'max:50'],
            'prodi'    => ['nullable', 'exists:prodis,prodi'],
            'angkatan' => ['nullable', 'integer', 'between:2015,' . date('Y')],
            // Daftar putih: hanya kolom ini yang boleh dipakai mengurutkan
            'sort'     => ['nullable', 'regex:/^-?(nim|nama|angkatan)(,-?(nim|nama|angkatan))*$/'],
            'per_page' => ['nullable', 'integer', 'between:1,50'],
            // Daftar putih relasi sesuai model Mahasiswa saya
            'include'  => ['nullable', 'regex:/^(krsPertama|matkuls)(,(krsPertama|matkuls))*$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'sort.regex'    => 'sort hanya boleh berisi nim, nama, atau angkatan (awali dengan - untuk menurun), dipisah koma.',
            'include.regex' => 'include hanya boleh berisi krsPertama atau matkuls, dipisah koma.',
            'prodi.exists'  => 'Kode prodi tidak dikenal.',
            'integer'       => ':attribute harus berupa bilangan bulat.',
            'between'       => ':attribute harus antara :min dan :max.',
            'max'           => ':attribute maksimal :max karakter.',
        ];
    }

    // Nama kolom di pesan apa adanya (tanpa mengganti garis bawah dengan spasi)
    public function attributes(): array
    {
        return ['per_page' => 'per_page', 'q' => 'q'];
    }
}
