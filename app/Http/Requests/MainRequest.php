<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Classes\MakeResponse;

class MainRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Set the general normalizations
     */
    protected function prepareForValidation()
    {
        if ($this->has('email')) {
            $this->merge([
                'email' => strtolower(trim($this->email))
            ]);
        }
    }

    /**
     * Send the API response formatted
     */
    protected function failedValidation(Validator $validator): void
    {
        $response = MakeResponse::error()
            ->code(422)
            ->message('Error de validación')
            ->errors($validator->errors()->toArray())
            ->get();

        throw new HttpResponseException(response()->json($response, 422));
    }

    /**
     * Set the messages
     */
    public function messages(): array
    {
        return [
            '*.required' => 'El :attribute es obligatorio.',
            '*.email' => 'Debe ingresar un correo electrónico válido.',
            '*.exists' => 'El :attribute no existe en nuestro sistema.',
            '*.min' => 'Este campo debe tener al menos 6 caracteres.',
            '*.confirmed' => 'Las contraseñas no coinciden.',
        ];
    }
}
