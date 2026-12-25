<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    use ValidatesUsername;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'username' => $this->usernameRules($this->user()),
            'bio' => ['nullable', 'string', 'max:160'],
            'avatar' => ['nullable', 'file', 'mimes:jpg,png,webp', 'max:8192'],
        ];
    }

    public function messages(): array
    {
        return [
            ...$this->usernameMessages(),
            'avatar.mimes' => 'Choose a JPG, PNG or WebP photo.',
            'avatar.max' => 'Choose a photo smaller than 8 MB.',
            'avatar.uploaded' => 'The photo did not upload. Try one smaller than 8 MB.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->lowercase('username');
    }
}
