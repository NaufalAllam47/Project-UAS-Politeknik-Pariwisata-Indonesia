<?php

namespace App\Http\Requests\Admin;

use App\Models\TourPackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TourPackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin', 'editor');
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');
        $slug = is_string($slug) && trim($slug) !== '' ? Str::slug($slug) : null;

        $rawFasilitas = $this->input('fasilitas_termasuk');
        $items = [];

        if (is_string($rawFasilitas)) {
            $parts = preg_split('/\R+/u', $rawFasilitas) ?: [];
            $items = array_map(static fn ($line) => trim(ltrim((string) $line, "-•* \t")), $parts);
        } elseif (is_array($rawFasilitas)) {
            $items = array_map(static fn ($line) => trim((string) $line), $rawFasilitas);
        }

        $items = array_values(array_unique(array_filter($items, static fn ($line) => $line !== '')));

        $this->merge([
            'slug' => $slug,
            'program_studi_id' => filled($this->input('program_studi_id')) ? $this->input('program_studi_id') : null,
            'fasilitas_termasuk' => $items,
            'hapus_thumbnail' => $this->boolean('hapus_thumbnail'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $upload = config('portal.upload');
        $record = $this->route('tourPackage');
        $ignoreId = $record instanceof TourPackage ? $record->getKey() : null;

        $uniqueSlug = Rule::unique('tour_packages', 'slug');

        if ($ignoreId) {
            $uniqueSlug->ignore($ignoreId);
        }

        $kapasitasMaxRules = ['nullable', 'integer', 'min:1', 'max:100000'];

        if ($this->filled('kapasitas_min')) {
            $kapasitasMaxRules[] = 'gte:kapasitas_min';
        }

        return [
            'program_studi_id' => ['nullable', 'integer', 'exists:program_studis,id'],
            'nama_paket' => ['required', 'string', 'min:3', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'durasi' => ['nullable', 'string', 'max:50'],
            'harga' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'kapasitas_min' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'kapasitas_max' => $kapasitasMaxRules,
            'deskripsi' => ['nullable', 'string', 'max:10000'],
            'fasilitas_termasuk' => ['nullable', 'array', 'max:30'],
            'fasilitas_termasuk.*' => ['string', 'max:150'],
            'thumbnail' => [
                'nullable',
                'file',
                'max:' . $upload['image_max_kb'],
                'mimes:' . $upload['image_mimes'],
                'mimetypes:' . $upload['image_mimetypes'],
            ],
            'hapus_thumbnail' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'program_studi_id' => 'program studi',
            'nama_paket' => 'nama paket',
            'slug' => 'slug',
            'durasi' => 'durasi',
            'harga' => 'harga',
            'kapasitas_min' => 'kapasitas minimal',
            'kapasitas_max' => 'kapasitas maksimal',
            'deskripsi' => 'deskripsi',
            'fasilitas_termasuk' => 'fasilitas termasuk',
            'fasilitas_termasuk.*' => 'item fasilitas termasuk',
            'thumbnail' => 'gambar sampul',
            'hapus_thumbnail' => 'hapus gambar sampul',
            'is_active' => 'status aktif',
        ];
    }
}
