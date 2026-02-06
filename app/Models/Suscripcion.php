<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Suscripcion extends Model
{
    use HasFactory;
    protected $fillable = [
    'Plan',
    'CostoMensual',
    'MaximoDias',
    'Vencimiento',
];
}
