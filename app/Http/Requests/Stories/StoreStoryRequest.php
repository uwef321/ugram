<?php

namespace App\Http\Requests\Stories;

use Illuminate\Foundation\Http\FormRequest;

class StoreStoryRequest extends FormRequest
{
    protected $errorBag = 'story';

    public function rules(): array
    {
        return [
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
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
        ];
    }
}
