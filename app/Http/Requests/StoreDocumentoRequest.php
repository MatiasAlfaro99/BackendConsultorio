<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        // RF2: Solo Administrador y Dirección pueden subir documentos
        return in_array($user->role, ['admin', 'director']);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            // Regla clave: Debe ser un archivo válido, y de los tipos permitidos
            'archivo' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'], // Máx 5MB
            'categoria' => ['nullable', 'string', 'max:100'],
        ];
    }
}
