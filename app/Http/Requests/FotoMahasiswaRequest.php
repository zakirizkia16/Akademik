<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FotoMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // siapa yang boleh diperiksa policy di controller (Gate::authorize)
    }

    public function rules(): array
    {
        return [
            // bail: berhenti pada rule pertama yang gagal (tampilkan satu pesan saja)
            // image + mimes: tipe file diperiksa dari ISI file (MIME), bukan dari ekstensi nama file
            // max dalam KB (1024 = 1 MB); dimensions membatasi ukuran piksel minimum
            'foto' => [
                'bail',
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:1024',
                'dimensions:min_width=200,min_height=200',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required'   => 'Foto wajib dikirim (form-data, key foto, type File).',
            'foto.uploaded'   => 'Foto gagal di-upload (periksa upload_max_filesize di php.ini).',
            'foto.image'      => 'Foto harus berupa file gambar.',
            'foto.mimes'      => 'Foto harus berformat JPG atau PNG.',
            'foto.max'        => 'Ukuran foto maksimal 1 MB (1024 KB).',
            'foto.dimensions' => 'Foto minimal 200 x 200 piksel.',
        ];
    }
}
