<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\Profile\ValidatesUsername;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    use ValidatesUsername;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:60'],
            'username' => $this->usernameRules(),
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')],
            'password' => ['required', 'string', Password::min(8)],
        ];
    }

    public function messages(): array
    {
        return [
            ...$this->usernameMessages(),
            'email.unique' => 'There is already an account with this email.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->lowercase('username', 'email');
    }
}
