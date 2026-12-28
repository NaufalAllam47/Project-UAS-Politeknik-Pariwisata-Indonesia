<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email_resmi' => filled($this->input('email_resmi')) ? mb_strtolower(trim((string) $this->input('email_resmi'))) : null,
            'hapus_foto_direktur' => $this->boolean('hapus_foto_direktur'),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');

        return [
            'site_name' => ['required', 'string', 'max:100'],
            'site_short_name' => ['nullable', 'string', 'max:50'],
            'site_tagline' => ['nullable', 'string', 'max:200'],
            'site_description' => ['nullable', 'string', 'max:500'],

            'alamat_kampus' => ['nullable', 'string', 'max:300'],
            'nomor_wa_humas' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
            'email_resmi' => ['nullable', 'string', 'email', 'max:150'],
            'jam_layanan' => ['nullable', 'string', 'max:150'],
            'link_siakad' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'link_pmb' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'maps_embed_url' => ['nullable', 'string', 'max:500', 'url:http,https'],

            'instagram_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'facebook_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'youtube_url' => ['nullable', 'string', 'max:255', 'url:http,https'],

            'foto_direktur' => [
                'nullable',
                'file',
                'max:' . $upload['image_max_kb'],
                'mimes:' . $upload['image_mimes'],
                'mimetypes:' . $upload['image_mimetypes'],
            ],
            'hapus_foto_direktur' => ['boolean'],
            'nama_direktur' => ['nullable', 'string', 'max:150'],
            'jabatan_direktur' => ['nullable', 'string', 'max:150'],
            'sejarah' => ['nullable', 'string', 'max:20000'],
            'visi' => ['nullable', 'string', 'max:5000'],
            'misi' => ['nullable', 'string', 'max:10000'],
            'sambutan_direktur' => ['nullable', 'string', 'max:20000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'site_name' => 'nama situs',
            'site_short_name' => 'nama singkat situs',
            'site_tagline' => 'tagline situs',
            'site_description' => 'deskripsi situs',
            'alamat_kampus' => 'alamat kampus',
            'nomor_wa_humas' => 'nomor WhatsApp humas',
            'email_resmi' => 'email resmi',
            'jam_layanan' => 'jam layanan',
            'link_siakad' => 'tautan SIAKAD',
            'link_pmb' => 'tautan portal PMB eksternal',
            'maps_embed_url' => 'URL embed Google Maps',
            'instagram_url' => 'URL Instagram',
            'facebook_url' => 'URL Facebook',
            'youtube_url' => 'URL YouTube',
            'foto_direktur' => 'foto direktur',
            'hapus_foto_direktur' => 'hapus foto direktur',
            'nama_direktur' => 'nama direktur',
            'jabatan_direktur' => 'jabatan direktur',
            'sejarah' => 'sejarah kampus',
            'visi' => 'visi',
            'misi' => 'misi',
            'sambutan_direktur' => 'sambutan direktur',
        ];
    }
}
