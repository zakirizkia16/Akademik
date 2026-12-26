<?php


namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DokumenMahasiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // siapa yang boleh diperiksa policy di controller (Gate::authorize)
    }

    public function rules(): array
    {
        return [
            'dokumen' => ['required', 'file', 'mimes:pdf', 'max:2048'], // PDF, maksimal 2 MB
        ];
    }

    public function messages(): array
    {
        return [
            'dokumen.required' => 'Dokumen wajib dikirim (form-data, key dokumen, type File).',
            'dokumen.uploaded' => 'Dokumen gagal di-upload (periksa upload_max_filesize di php.ini).',
            'dokumen.mimes'    => 'Dokumen harus berformat PDF.',
            'dokumen.max'      => 'Ukuran dokumen maksimal 2 MB (2048 KB).',
        ];
    }
}
