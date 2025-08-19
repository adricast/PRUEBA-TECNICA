<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="User",
 *     @OA\Property(property="id", type="integer"),
 *     @OA\Property(property="usuario", type="string"),
 *     @OA\Property(property="primerNombre", type="string"),
 *     @OA\Property(property="segundoNombre", type="string")
 * )
 */

   protected $table = 'users';

    protected $fillable = [
        'usuario',
        'primerNombre',
        'segundoNombre',
        'primerApellido',
        'segundoApellido',
        'email',
        'idDepartamento',
        'idCargo'
    ];

    // Relaciones
    public function departamento() {
        return $this->belongsTo(Departamento::class, 'idDepartamento');
    }

    public function cargo() {
        return $this->belongsTo(Cargo::class, 'idCargo');
    }

    // Campos ocultos (puedes mantener solo si necesitas seguridad)
    protected $hidden = [
        // 'password', 'remember_token' si no existen
    ];

    // Casts (opcional, si no hay fechas especiales)
    protected $casts = [
        // 'created_at' => 'datetime', etc.
    ];
}
