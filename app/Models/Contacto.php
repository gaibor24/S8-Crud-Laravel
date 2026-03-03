<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contacto extends Model
{
    protected $fillable = ['persona_id', 'tipo', 'numero', 'descripcion'];

    public function persona()
    {
        return $this->belongsTo(Persona::class);
    }
}
