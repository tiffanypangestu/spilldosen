<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $userId = auth()->id();
        $profileId = auth()->user()->profile->id ?? null;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username,' . $userId],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $userId],
            'bio' => ['nullable', 'string', 'max:1000'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'npm' => ['nullable', 'string', 'max:20', 'unique:profiles,npm,' . $profileId],
            'angkatan' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'fakultas_id' => ['nullable', 'exists:fakultas,id'],
            'jurusan_id' => ['nullable', 'exists:jurusan,id'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // 2MB max
        ];
    }
}
