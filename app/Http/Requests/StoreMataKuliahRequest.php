<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMataKuliahRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_mk' => ['required', 'string', 'max:10', 'unique:mata_kuliahs,kode_mk'],
            'nama_mk' => ['required', 'string', 'min:3', 'max:100'],
            'sks'     => ['required', 'integer', 'between:1,6'],
            'dosen'   => ['required', 'string', 'min:3', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique'   => ':attribute :input sudah terdaftar.',
            'min'      => ':attribute minimal :min karakter.',
            'max'      => ':attribute maksimal :max karakter.',
            'integer'  => ':attribute harus berupa bilangan bulat.',
            'between'  => ':attribute harus antara :min sampai :max.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kode_mk' => 'Kode mata kuliah',
            'nama_mk' => 'Nama mata kuliah',
            'sks'     => 'SKS',
            'dosen'   => 'Dosen pengampu',
        ];
    }
}
