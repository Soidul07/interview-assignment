<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShortUrlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'original_url' => 'required|url|max:2048',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'nullable|boolean',
        ];
    }
}
