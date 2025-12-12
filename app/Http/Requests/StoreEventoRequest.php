<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventoRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado a hacer esta petición.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        // RF7: Administrador y Dirección pueden agregar y editar eventos.
        return in_array($user->role, ['director', 'admin']);
    }

    /**
     * Reglas de validación.
     */
    public function rules(): array
    {
        return [
            'titulo' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
            // Las fechas deben ser válidas
            'fecha_inicio' => ['required', 'date'],
            // La fecha fin debe existir y ser posterior a la fecha inicio
            'fecha_fin' => ['required', 'date', 'after:fecha_inicio'], 
            'lugar' => ['nullable', 'string'],
        ];
    }
}
