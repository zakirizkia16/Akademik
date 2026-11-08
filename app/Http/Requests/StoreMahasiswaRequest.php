<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nim'  => preg_replace('/\s+/', '', (string) $this->input('nim')),
            'nama' => preg_replace('/\s+/', ' ', (string) $this->input('nama')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nim'      => ['required', 'digits:8', 'unique:mahasiswas,nim'],
            'nama'     => ['required', 'string', 'min:3', 'max:100'],
            'angkatan' => ['required', 'integer', 'between:2015,' . date('Y')],
            'prodi'    => ['required', 'exists:prodis,prodi'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'digits'   => ':attribute harus terdiri dari :digits angka.',
            'unique'   => ':attribute :input sudah terdaftar.',
            'min'      => ':attribute minimal :min karakter.',
            'max'      => ':attribute maksimal :max karakter.',
            'integer'  => ':attribute harus berupa bilangan bulat.',
            'between'  => ':attribute harus antara :min dan :max.',
            'exists'   => ':attribute yang dipilih tidak ada di database.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nim'      => 'NIM',
            'nama'     => 'Nama',
            'angkatan' => 'Angkatan',
            'prodi'    => 'Program studi',
        ];
    }
}
