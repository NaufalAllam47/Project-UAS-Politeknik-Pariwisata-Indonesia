<?php

namespace App\Http\Requests;

use App\Models\JadwalPmb;
use App\Models\ProgramStudi;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendaftaranPmbRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nama_lengkap' => trim((string) $this->input('nama_lengkap')),
            'nik' => preg_replace('/\D+/', '', (string) $this->input('nik')),
            'tempat_lahir' => trim((string) $this->input('tempat_lahir')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'no_hp' => preg_replace('/\D+/', '', (string) $this->input('no_hp')),
            'alamat' => trim((string) $this->input('alamat')),
            'asal_sekolah' => trim((string) $this->input('asal_sekolah')),
            // Honeypot anti-spam: field tersembunyi harus tetap kosong.
            'website' => trim((string) $this->input('website')),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'jadwal_pmb_id' => ['required', 'integer', Rule::exists('jadwal_pmbs', 'id')],
            'program_studi_id' => ['required', 'integer', Rule::exists('program_studis', 'id')],
            'nama_lengkap' => ['required', 'string', 'min:3', 'max:150'],
            'nik' => ['required', 'digits:16', 'unique:pendaftar_pmbs,nik'],
            'tempat_lahir' => ['required', 'string', 'min:2', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today', 'after:1940-01-01'],
            'jenis_kelamin' => ['required', 'string', Rule::in(config('portal.jenis_kelamin', ['L', 'P']))],
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:pendaftar_pmbs,email'],
            'no_hp' => ['required', 'string', 'regex:/^(?:08|628)[0-9]{7,11}$/'],
            'alamat' => ['required', 'string', 'min:10', 'max:500'],
            'asal_sekolah' => ['required', 'string', 'min:3', 'max:150'],
            'tahun_lulus' => ['required', 'integer', 'min:1990', 'max:' . (now()->year + 1)],
            'setuju' => ['required', 'accepted'],
            'website' => ['nullable', 'string', 'max:0'],
        ];
    }

    /**
     * Pastikan gelombang yang dipilih sedang dibuka dan program studi aktif.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if (! $validator->errors()->has('jadwal_pmb_id')) {
                    $jadwal = JadwalPmb::query()->find($this->input('jadwal_pmb_id'));

                    if (! $jadwal) {
                        $validator->errors()->add('jadwal_pmb_id', 'Gelombang pendaftaran yang dipilih tidak ditemukan.');
                    } elseif ($jadwal->status()['label'] !== 'Sedang Dibuka') {
                        $validator->errors()->add('jadwal_pmb_id', 'Gelombang pendaftaran yang dipilih sedang tidak dibuka.');
                    }
                }

                if (! $validator->errors()->has('program_studi_id')) {
                    $prodi = ProgramStudi::query()->find($this->input('program_studi_id'));

                    if (! $prodi || ! $prodi->is_active) {
                        $validator->errors()->add('program_studi_id', 'Program studi yang dipilih tidak menerima pendaftaran.');
                    }
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'jadwal_pmb_id.required' => 'Gelombang pendaftaran wajib dipilih.',
            'jadwal_pmb_id.exists' => 'Gelombang pendaftaran yang dipilih tidak valid.',
            'program_studi_id.required' => 'Program studi wajib dipilih.',
            'program_studi_id.exists' => 'Program studi yang dipilih tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.min' => 'Nama lengkap minimal 3 karakter.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 150 karakter.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',
            'nik.unique' => 'NIK tersebut sudah terdaftar.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tempat_lahir.max' => 'Tempat lahir maksimal 100 karakter.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin yang dipilih tidak valid.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Email maksimal 150 karakter.',
            'email.unique' => 'Email tersebut sudah digunakan pendaftaran lain.',
            'no_hp.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor HP tidak valid. Gunakan format 08xxxxxxxxxx atau 628xxxxxxxxxx.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'alamat.min' => 'Alamat lengkap minimal 10 karakter.',
            'alamat.max' => 'Alamat lengkap maksimal 500 karakter.',
            'asal_sekolah.required' => 'Asal sekolah wajib diisi.',
            'asal_sekolah.min' => 'Asal sekolah minimal 3 karakter.',
            'asal_sekolah.max' => 'Asal sekolah maksimal 150 karakter.',
            'tahun_lulus.required' => 'Tahun lulus wajib diisi.',
            'tahun_lulus.integer' => 'Tahun lulus harus berupa angka.',
            'tahun_lulus.min' => 'Tahun lulus tidak valid.',
            'tahun_lulus.max' => 'Tahun lulus tidak valid.',
            'setuju.required' => 'Anda harus menyetujui pernyataan kebenaran data.',
            'setuju.accepted' => 'Anda harus menyetujui pernyataan kebenaran data.',
            'website.max' => 'Pendaftaran tidak dapat diproses.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'jadwal_pmb_id' => 'gelombang pendaftaran',
            'program_studi_id' => 'program studi',
            'nama_lengkap' => 'nama lengkap',
            'nik' => 'NIK',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'jenis_kelamin' => 'jenis kelamin',
            'email' => 'email',
            'no_hp' => 'nomor HP',
            'alamat' => 'alamat lengkap',
            'asal_sekolah' => 'asal sekolah',
            'tahun_lulus' => 'tahun lulus',
            'setuju' => 'persetujuan',
        ];
    }
}
