<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AprobarPresupuestoRequest extends FormRequest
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
            'nro_presupuesto' => ['required', 'string', 'max:255'],
            'cliente' => ['required', 'string', 'max:255'],
            'chasis' => ['required', 'string', 'max:255'],
            'nro_ot' => ['required', 'string', 'max:255'],
            'estado_id' => ['required', 'string', 'max:5'],
            'versionado' => ['required', 'string', 'max:1'],
            'filial_id' => ['required', 'string', 'max:5'],
            'usuario' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nro_presupuesto.required' => 'El campo del Nro. Presupuesto es obligatorio.',
            'nro_presupuesto.string' => 'El campo del Nro. Presupuesto debe ser una cadena.',
            'nro_presupuesto.max' => 'El campo del Nro. Presupuesto no debe tener más de 255 caracteres.',
            'cliente.required' => 'El campo del Cliente es obligatorio.',
            'cliente.string' => 'El campo del Cliente debe ser una cadena.',
            'cliente.max' => 'El campo del Cliente no debe tener más de 255 caracteres.',
            'chasis.required' => 'El campo del Chasis es obligatorio.',
            'chasis.string' => 'El campo del Chasis debe ser una cadena.',
            'chasis.max' => 'El campo del Chasis no debe tener más de 255 caracteres.',
            'nro_ot.required' => 'El campo del Nro. de la OT es obligatorio.',
            'nro_ot.string' => 'El campo del Nro. de la OT debe ser una cadena.',
            'nro_ot.max' => 'El campo del Nro. de la OT no debe tener más de 255 caracteres.',
            'estado_id.required' => 'El campo del Estado es obligatorio.',
            'estado_id.string' => 'El campo del Estado debe ser una cadena.',
            'estado_id.max' => 'El campo del Estado no debe tener más de 5 caracteres.',
            'versionado.required' => 'El campo del Versionado es obligatorio.',
            'versionado.string' => 'El campo del Versionado debe ser una cadena.',
            'versionado.max' => 'El campo del Versionado no debe tener más de un carácter.',
            'filial_id.required' => 'El campo del Filial es obligatorio.',
            'filial_id.string' => 'El campo del Filial debe ser una cadena.',
            'filial_id.max' => 'El campo del Filial no debe tener más de 5 caracteres.',
            'usuario.required' => 'El campo del Usuario es obligatorio.',
            'usuario.string' => 'El campo del Usuario debe ser una cadena.',
            'usuario.max' => 'El campo del Usuario no debe tener más de 255 caracteres.',
        ];
    }
}
