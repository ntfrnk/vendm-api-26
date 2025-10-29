<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'nullable|string|max:120',
            'lastname' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:40',
            'bio' => 'nullable|string|max:500',
        ];
    }
}
