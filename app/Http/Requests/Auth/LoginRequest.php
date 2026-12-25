<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    private const MAX_ATTEMPTS = 5;

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureNotLockedOut();

        $credentials = ['email' => $this->email(), 'password' => $this->validated('password')];

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => 'That email and password do not match.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    private function ensureNotLockedOut(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => "Too many tries. Wait {$seconds} seconds and try again.",
        ]);
    }

    private function email(): string
    {
        return Str::lower($this->validated('email'));
    }

    private function throttleKey(): string
    {
        return "login|{$this->email()}|{$this->ip()}";
    }
}
