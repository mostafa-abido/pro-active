<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string'],
            'image'        => ['nullable', 'image', 'max:2048'],
            'rating'       => ['nullable', 'integer', 'min:1', 'max:5'],
            'order'        => ['nullable', 'integer', 'min:0'],
            'is_active'    => ['nullable', 'boolean'],
        ];
    }
}
