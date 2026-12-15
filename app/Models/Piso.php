<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piso extends Model
{
    protected $table = 'pisos';

    protected $fillable = [
        'direccion',
        'metros',
        'habitaciones',
        'precio',
        'amueblado',
    ];

    protected function casts(): array
    {
        return [
            'amueblado' => 'boolean',
        ];
    }
}
