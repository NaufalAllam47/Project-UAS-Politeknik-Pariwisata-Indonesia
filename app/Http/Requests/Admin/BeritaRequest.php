<?php

namespace App\Http\Requests\Admin;

use App\Models\Berita;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class BeritaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin', 'editor');
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');
        $slug = is_string($slug) && trim($slug) !== '' ? Str::slug($slug) : null;

        $publishedAt = $this->input('published_at');

        if (is_string($publishedAt)) {
            $publishedAt = trim($publishedAt);

            if ($publishedAt === '') {
                $publishedAt = null;
            } else {
                try {
                    $publishedAt = Carbon::parse($publishedAt)->format('Y-m-d H:i:s');
                } catch (Throwable) {
                    // Biarkan nilai asli agar gagal pada aturan validasi tanggal.
                }
            }
        }

        $this->merge([
            'slug' => $slug,
            'published_at' => $publishedAt,
            'hapus_thumbnail' => $this->boolean('hapus_thumbnail'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');
        $record = $this->route('berita');
        $ignoreId = $record instanceof Berita ? $record->getKey() : null;

        $uniqueSlug = Rule::unique('beritas', 'slug');

        if ($ignoreId) {
            $uniqueSlug->ignore($ignoreId);
        }

        return [
            'judul' => ['required', 'string', 'min:5', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'kategori' => ['required', 'string', Rule::in(config('portal.kategori_berita', ['berita', 'pengumuman', 'agenda']))],
            'konten' => ['required', 'string', 'min:20', 'max:30000'],
            'thumbnail' => [
                'nullable',
                'file',
                'max:' . $upload['image_max_kb'],
                'mimes:' . $upload['image_mimes'],
                'mimetypes:' . $upload['image_mimetypes'],
            ],
            'published_at' => ['nullable', 'date'],
            'hapus_thumbnail' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul',
            'slug' => 'slug',
            'kategori' => 'kategori',
            'konten' => 'isi berita',
            'thumbnail' => 'gambar sampul',
            'published_at' => 'tanggal terbit',
            'hapus_thumbnail' => 'hapus gambar sampul',
        ];
    }
}
