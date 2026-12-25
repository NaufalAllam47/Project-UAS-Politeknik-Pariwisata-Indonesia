<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FasilitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'program_studi_id' => filled($this->input('program_studi_id')) ? $this->input('program_studi_id') : null,
            'hapus_gambar' => $this->boolean('hapus_gambar'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');

        return [
            'program_studi_id' => ['nullable', 'integer', 'exists:program_studis,id'],
            'nama' => ['required', 'string', 'min:2', 'max:150'],
            'kategori' => ['nullable', 'string', 'max:60'],
            'deskripsi' => ['nullable', 'string', 'max:3000'],
            'gambar' => [
                'nullable',
                'file',
                'max:' . $upload['image_max_kb'],
                'mimes:' . $upload['image_mimes'],
                'mimetypes:' . $upload['image_mimetypes'],
            ],
            'hapus_gambar' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'program_studi_id' => 'program studi',
            'nama' => 'nama fasilitas',
            'kategori' => 'kategori',
            'deskripsi' => 'deskripsi',
            'gambar' => 'gambar fasilitas',
            'hapus_gambar' => 'hapus gambar',
        ];
    }
}
