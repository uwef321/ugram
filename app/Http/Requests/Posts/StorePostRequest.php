<?php

namespace App\Http\Requests\Posts;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public const CAPTION_LIMIT = 2200;

    protected function prepareForValidation(): void
    {
        if (is_string($this->caption)) {
            $this->merge(['caption' => str_replace("\r\n", "\n", $this->caption)]);
        }
    }

    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'caption' => ['nullable', 'string', 'max:'.self::CAPTION_LIMIT],
            'location' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required' => 'Choose a photo first.',
            'image.image' => 'Use a JPG, PNG or WebP photo.',
            'image.mimes' => 'Use a JPG, PNG or WebP photo.',
            'image.max' => 'Use a photo smaller than 8 MB.',
            'image.uploaded' => 'That photo did not upload. Try a smaller one.',
            'caption.max' => 'Keep the caption under :max characters.',
            'location.max' => 'Keep the location under :max characters.',
        ];
    }
}
