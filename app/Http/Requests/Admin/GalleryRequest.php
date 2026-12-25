<?php

namespace App\Http\Requests\Admin;

use App\Models\Gallery;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin', 'editor');
    }

    protected function prepareForValidation(): void
    {
        $videoUrl = trim((string) $this->input('video_url'));

        if ($this->input('media_type') !== 'video') {
            $videoUrl = '';
        }

        if ($videoUrl !== '' && ! preg_match('#^https?://#i', $videoUrl)) {
            $videoUrl = 'https://' . $videoUrl;
        }

        $this->merge([
            'tour_package_id' => filled($this->input('tour_package_id')) ? $this->input('tour_package_id') : null,
            'video_url' => $videoUrl === '' ? null : $videoUrl,
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');
        $mediaType = (string) $this->input('media_type');

        $fileRules = $mediaType === 'video'
            ? [
                'nullable',
                'file',
                'max:' . $upload['video_max_kb'],
                'mimes:' . $upload['video_mimes'],
                'mimetypes:' . $upload['video_mimetypes'],
            ]
            : [
                'nullable',
                'file',
                'max:' . $upload['gallery_image_max_kb'],
                'mimes:' . $upload['image_mimes'],
                'mimetypes:' . $upload['image_mimetypes'],
            ];

        return [
            'judul' => ['required', 'string', 'min:3', 'max:180'],
            'kategori' => ['required', 'string', Rule::in(config('portal.kategori_galeri', ['fasilitas', 'praktik', 'event', 'wisata_edukasi']))],
            'media_type' => ['required', 'string', Rule::in(config('portal.media_type', ['image', 'video']))],
            'tour_package_id' => ['nullable', 'integer', 'exists:tour_packages,id'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'file' => $fileRules,
            'video_url' => ['nullable', 'string', 'max:255', 'url:http,https'],
            'is_featured' => ['boolean'],
        ];
    }

    /**
     * Pastikan setiap item galeri memiliki sumber media: unggahan berkas atau
     * tautan video (khusus video), atau mempertahankan berkas lama saat edit.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $record = $this->route('galeri');
                $existing = $record instanceof Gallery ? $record : null;

                $mediaType = (string) $this->input('media_type');
                $hasUpload = $this->hasFile('file');
                $hasVideoUrl = $mediaType === 'video' && filled($this->input('video_url'));
                $keepExisting = $existing !== null
                    && filled($existing->file_path)
                    && $existing->media_type === $mediaType;

                if ($hasUpload || $hasVideoUrl || $keepExisting) {
                    return;
                }

                $validator->errors()->add(
                    'file',
                    $mediaType === 'video'
                        ? 'Unggah berkas video atau masukkan tautan YouTube/Vimeo.'
                        : 'Berkas gambar wajib diunggah.'
                );
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul',
            'kategori' => 'kategori',
            'media_type' => 'jenis media',
            'tour_package_id' => 'paket wisata',
            'caption' => 'keterangan',
            'file' => 'berkas media',
            'video_url' => 'tautan video',
            'is_featured' => 'status unggulan',
        ];
    }
}
