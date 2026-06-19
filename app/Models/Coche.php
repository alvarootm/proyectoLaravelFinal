<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coche extends Model
{
    protected $table = 'coche';

    protected $fillable = [
        'modelo',
        'unidades',
        'concesionario'
    ];

    public $timestamps = false;
}