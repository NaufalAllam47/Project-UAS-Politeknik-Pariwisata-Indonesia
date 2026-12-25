<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PendaftarStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $catatan = trim((string) $this->input('catatan_admin'));

        $this->merge([
            'catatan_admin' => $catatan === '' ? null : $catatan,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(config('portal.status_pendaftar', ['baru', 'diproses', 'diterima', 'ditolak']))],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status pendaftaran wajib dipilih.',
            'status.in' => 'Status pendaftaran yang dipilih tidak valid.',
            'catatan_admin.max' => 'Catatan admin maksimal 1000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'status' => 'status pendaftaran',
            'catatan_admin' => 'catatan admin',
        ];
    }
}
