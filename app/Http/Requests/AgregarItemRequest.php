<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgregarItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cualquier usuario (invitado o registrado) puede agregar al carrito
    }

    public function rules(): array
    {
        return [
            // Validamos contra la tabla de variantes, no la de productos generales
            'variante_id' => 'required|exists:variantes_producto,id',
            'cantidad'    => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'variante_id.required' => 'Debes seleccionar una variante del producto.',
            'variante_id.exists'   => 'La variante seleccionada no existe o no está disponible.',
            'cantidad.min'         => 'La cantidad mínima es 1.',
        ];
    }
}