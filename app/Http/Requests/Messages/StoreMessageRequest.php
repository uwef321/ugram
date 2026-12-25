<?php

namespace App\Http\Requests\Messages;

use Illuminate\Foundation\Http\FormRequest;

class StoreMessageRequest extends FormRequest
{
    public function rules(): array
    {
        return ['body' => ['required', 'string', 'max:2000']];
    }

    public function messages(): array
    {
        return [
            'body.required' => 'Write something first.',
            'body.max' => 'Keep it under :max characters.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $body = $this->input('body');

        if (is_string($body)) {
            $this->merge(['body' => trim(str_replace("\r\n", "\n", $body))]);
        }
    }
}
