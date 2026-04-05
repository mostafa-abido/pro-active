<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContactInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'address'                => ['nullable', 'string', 'max:500'],
            'phone'                  => ['nullable', 'string', 'max:50'],
            'email'                  => ['nullable', 'email', 'max:255'],
            'opening_hours'          => ['nullable', 'array'],
            'opening_hours.*.day'    => ['required_with:opening_hours', 'string'],
            'opening_hours.*.hours'  => ['required_with:opening_hours', 'string'],
            'social_links'           => ['nullable', 'array'],
            'social_links.facebook'  => ['nullable', 'url'],
            'social_links.instagram' => ['nullable', 'url'],
            'social_links.youtube'   => ['nullable', 'url'],
        ];
    }
}
