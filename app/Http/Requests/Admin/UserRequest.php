<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $record = $this->route('user');
        $ignoreId = $record instanceof User ? $record->getKey() : null;

        $uniqueEmail = Rule::unique('users', 'email');

        if ($ignoreId) {
            $uniqueEmail->ignore($ignoreId);
        }

        $passwordRules = $ignoreId
            ? ['nullable', 'string', 'min:8', 'max:100', 'confirmed']
            : ['required', 'string', 'min:8', 'max:100', 'confirmed'];

        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', $uniqueEmail],
            'role' => ['required', 'string', Rule::in(config('portal.roles', ['admin', 'editor']))],
            'password' => $passwordRules,
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'email' => 'email',
            'role' => 'peran',
            'password' => 'kata sandi',
            'password_confirmation' => 'konfirmasi kata sandi',
        ];
    }
}
