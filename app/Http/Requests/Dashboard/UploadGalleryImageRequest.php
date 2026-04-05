<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UploadGalleryImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image'   => ['required', 'image', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:255'],
            'order'   => ['nullable', 'integer', 'min:0'],
        ];
    }
}
