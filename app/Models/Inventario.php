<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    use HasFactory;

    // Permitir inserción masiva en estos campos
    protected $fillable = [
        'sku', 
        'cantidad', 
        'metro', 
        'fecha'
    ];
}