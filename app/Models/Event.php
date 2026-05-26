<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Permitimos que se puedan guardar datos en masa en estas dos columnas
    protected $fillable = ['name', 'location'];
}