<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GenerarTokenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'usuario' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'usuario.required' => 'El campo del Usuario es obligatorio.',
            'usuario.string' => 'El campo del Usuario debe ser una cadena.',
            'usuario.max' => 'El campo del Usuario no debe tener más de 255 caracteres.',
        ];
    }
}
