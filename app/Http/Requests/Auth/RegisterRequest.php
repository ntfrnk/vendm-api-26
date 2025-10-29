<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\MainRequest;

class RegisterRequest extends MainRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'name' => 'nullable|string|max:120',
            'lastname' => 'nullable|string|max:120',
        ];
    }
}
