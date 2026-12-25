<?php

namespace App\Http\Requests\Profile;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

trait ValidatesUsername
{
    protected function lowercase(string ...$fields): void
    {
        $this->merge(array_map(Str::lower(...), array_filter($this->only($fields), is_string(...))));
    }

    protected function usernameRules(?User $owner = null): array
    {
        return [
            'required',
            'string',
            'max:30',
            'regex:/^(?=.*[a-z0-9])[a-z0-9._]+$/D',
            Rule::unique('users')->ignore($owner),
        ];
    }

    protected function usernameMessages(): array
    {
        return [
            'username.regex' => 'Use letters, numbers, dots and underscores, with at least one letter or number.',
            'username.unique' => 'That username is taken.',
        ];
    }
}
