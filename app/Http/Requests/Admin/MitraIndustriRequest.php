<?php

namespace App\Http\Requests\Admin;

use App\Models\MitraIndustri;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MitraIndustriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'website_url' => filled($this->input('website_url')) ? trim((string) $this->input('website_url')) : null,
            'hapus_logo' => $this->boolean('hapus_logo'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');
        $record = $this->route('mitraIndustri');
        $ignoreId = $record instanceof MitraIndustri ? $record->getKey() : null;

        $uniqueNama = Rule::unique('mitra_industris', 'nama_perusahaan');

        if ($ignoreId) {
            $uniqueNama->ignore($ignoreId);
        }

        return [
            'nama_perusahaan' => ['required', 'string', 'min:2', 'max:150', $uniqueNama],
            'sektor' => ['nullable', 'string', 'max:80'],
            'website_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'logo' => [
                'nullable',
                'file',
                'max:' . $upload['logo_max_kb'],
                'mimes:' . $upload['image_mimes'],
                'mimetypes:' . $upload['image_mimetypes'],
            ],
            'hapus_logo' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_perusahaan' => 'nama perusahaan',
            'sektor' => 'sektor industri',
            'website_url' => 'situs web',
            'logo' => 'logo perusahaan',
            'hapus_logo' => 'hapus logo',
        ];
    }
}
