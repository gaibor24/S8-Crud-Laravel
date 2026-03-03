<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $fillable = ['nombre', 'apellido', 'email', 'fecha_nac', 'direccion'];

    public function contactos()
    {
        return $this->hasMany(Contacto::class);
    }
}
