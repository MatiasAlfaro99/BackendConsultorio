<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rut',
        'cargo',
        'telefono',
        'jefe_id',
        'role',
        'tipo_contrato',
        'departamento',
        'lugar_trabajo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function jefe()
    {
        return $this->belongsTo(User::class, 'jefe_id');
    }

    public function subordinados()
    {
        return $this->hasMany(User::class, 'jefe_id');
    }
}
