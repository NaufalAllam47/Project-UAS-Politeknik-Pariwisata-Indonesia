<?php

namespace App\Http\Requests\Admin;

use App\Models\ProgramStudi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProgramStudiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $slug = $this->input('slug');
        $slug = is_string($slug) && trim($slug) !== '' ? Str::slug($slug) : null;

        $this->merge([
            'slug' => $slug,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $record = $this->route('programStudi');
        $ignoreId = $record instanceof ProgramStudi ? $record->getKey() : null;

        $uniqueNama = Rule::unique('program_studis', 'nama');
        $uniqueSlug = Rule::unique('program_studis', 'slug');

        if ($ignoreId) {
            $uniqueNama->ignore($ignoreId);
            $uniqueSlug->ignore($ignoreId);
        }

        return [
            'nama' => ['required', 'string', 'min:3', 'max:150', $uniqueNama],
            'slug' => ['nullable', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $uniqueSlug],
            'jenjang' => ['required', 'string', Rule::in(config('portal.jenjang', ['D3', 'D4']))],
            'akreditasi' => ['nullable', 'string', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'prospek_karier' => ['nullable', 'string', 'max:5000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama program studi',
            'slug' => 'slug',
            'jenjang' => 'jenjang',
            'akreditasi' => 'akreditasi',
            'deskripsi' => 'deskripsi',
            'prospek_karier' => 'prospek karier',
            'is_active' => 'status aktif',
        ];
    }
}
