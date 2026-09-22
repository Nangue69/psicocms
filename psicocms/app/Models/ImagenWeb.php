<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImagenWeb extends Model
{
    protected $table = 'imagenes_web';

    protected $fillable = ['clave', 'ruta', 'alt'];
}
