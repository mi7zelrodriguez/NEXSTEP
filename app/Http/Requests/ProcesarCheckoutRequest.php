<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProcesarCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_nombre'        => 'required|string|max:100',
            'cliente_email'         => 'required|email|max:100',
            'cliente_telefono'      => 'required|string|max:20',
            'cliente_direccion'     => 'required|string|max:255',
            'cliente_ciudad'        => 'required|string|max:100',
            'cliente_codigo_postal' => 'required|string|max:20',
            'metodo_pago_id'        => 'required|exists:metodos_pago,id',
            'notas'                 => 'nullable|string|max:500',
            'codigo_cupon'          => 'nullable|string|exists:cupones,codigo', // Validación contra BD
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_email.required'  => 'El correo electrónico es obligatorio para enviarte la confirmación.',
            'metodo_pago_id.required' => 'Por favor selecciona un método de pago.',
            'codigo_cupon.exists'     => 'El cupón ingresado no es válido.',
        ];
    }
}