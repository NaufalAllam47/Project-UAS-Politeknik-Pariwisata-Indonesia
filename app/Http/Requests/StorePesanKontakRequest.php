<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesanKontakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_pengirim' => trim((string) $this->input('nama_pengirim')),
            'email' => trim((string) $this->input('email')),
            'subjek' => trim((string) $this->input('subjek')),
            'pesan' => trim((string) $this->input('pesan')),
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nama_pengirim' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'subjek' => ['required', 'string', 'min:3', 'max:150'],
            'pesan' => ['required', 'string', 'min:10', 'max:3000'],
            // Honeypot anti-spam: field tersembunyi harus tetap kosong.
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_pengirim.required' => 'Nama lengkap wajib diisi.',
            'nama_pengirim.min' => 'Nama minimal 2 karakter.',
            'nama_pengirim.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'subjek.required' => 'Subjek pesan wajib diisi.',
            'subjek.min' => 'Subjek minimal 3 karakter.',
            'subjek.max' => 'Subjek maksimal 150 karakter.',
            'pesan.required' => 'Isi pesan wajib diisi.',
            'pesan.min' => 'Isi pesan minimal 10 karakter.',
            'pesan.max' => 'Isi pesan maksimal 3000 karakter.',
            'website.max' => 'Pesan tidak dapat diproses.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama_pengirim' => 'nama lengkap',
            'email' => 'email',
            'subjek' => 'subjek',
            'pesan' => 'pesan',
        ];
    }
}
