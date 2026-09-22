<?php

namespace App\Models;

use App\Models\Concerns\NormalizaTelefono;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Psicologa extends Authenticatable
{
    use NormalizaTelefono, Notifiable;

    protected $table = 'psicologas';

    protected $fillable = [
        'nombre',
        'apellidos',
        'email',
        'telefono',
        'password',
        'avatar',
        'tema_panel',
        'color_panel',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombre.' '.$this->apellidos);
    }

    public function getInicialesAttribute(): string
    {
        $inicial = fn (?string $texto) => $texto ? mb_strtoupper(mb_substr(trim($texto), 0, 1)) : '';

        return $inicial($this->nombre).$inicial($this->apellidos);
    }

    public static function unica(): ?self
    {
        return static::query()->first();
    }
}
