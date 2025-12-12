<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSolicitudRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Validamos que el tipo sea uno de los permitidos en la BD
            'tipo' => ['required', 'string', 'in:administrativo,vacaciones,feriado_legal,con_goce,sin_goce,devolucion_tiempo,otro'],
            
            // Fechas obligatorias
            'fecha_inicio' => ['required', 'date'],
            'fecha_fin' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            
            // Regla de Negocio: Si envía hora de inicio, DEBE enviar hora de fin
            'hora_inicio' => ['nullable', 'date_format:H:i'],
            'hora_fin' => ['nullable', 'date_format:H:i', 'required_with:hora_inicio', 'after:hora_inicio'],
            
            'motivo' => ['nullable', 'string', 'max:500'],
        ];
    }
}
