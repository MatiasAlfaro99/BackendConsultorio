<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre', 
        'ruta_archivo', 
        'categoria', 
        'tipo_mime', 
        'subido_por_id'
    ];
    
    public function autor()
    {
        return $this->belongsTo(User::class, 'subido_por_id');
    }
}
