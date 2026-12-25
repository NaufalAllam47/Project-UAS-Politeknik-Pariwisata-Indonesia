<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class JadwalPmbRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $brosurUrl = trim((string) $this->input('brosur_url'));

        $this->merge([
            'brosur_url' => $brosurUrl === '' ? null : $brosurUrl,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');

        return [
            'gelombang' => ['required', 'string', 'max:80'],
            'jalur_masuk' => ['required', 'string', 'max:100'],
            'tanggal_buka' => ['required', 'date'],
            'tanggal_tutup' => ['required', 'date', 'after_or_equal:tanggal_buka'],
            'biaya_daftar' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'brosur_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/[^\s]+|\/?[A-Za-z0-9][A-Za-z0-9_\-\/.]*)$/i'],
            'brosur_file' => [
                'nullable',
                'file',
                'max:' . $upload['pdf_max_kb'],
                'mimes:' . $upload['pdf_mimes'],
                'mimetypes:' . $upload['pdf_mimetypes'],
            ],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'gelombang' => 'gelombang',
            'jalur_masuk' => 'jalur masuk',
            'tanggal_buka' => 'tanggal buka',
            'tanggal_tutup' => 'tanggal tutup',
            'biaya_daftar' => 'biaya pendaftaran',
            'brosur_url' => 'tautan brosur',
            'brosur_file' => 'berkas brosur',
            'is_active' => 'status aktif',
        ];
    }
}
