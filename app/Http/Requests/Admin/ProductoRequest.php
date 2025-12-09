<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest {
    public function authorize(): bool { return true; } // Protegido por Middleware
    public function rules(): array {
        $rules = [
            'nombre' => 'required|max:150',
            'categoria_id' => 'required|exists:categorias,id',
            'marca_id' => 'required|exists:marcas,id',
            'precio_base' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string',
            'esta_activo' => 'boolean',
            'imagen' => 'nullable|image|max:2048' // Validación de archivo
        ];
        
        // Si es actualización, la imagen no es obligatoria
        if ($this->isMethod('post')) {
            // Lógica adicional si fuera necesario
        }
        return $rules;
    }
}