<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modulo extends Model
{
    protected $table='modulos';

    public function usuarios(){
           return $this->belongsToMany(User::class,'user_modulo')->withTimestamps();
    }

    public function opciones(){
           return $this->hasMany(Opcion::class,'modulo_id','id')
           ->orderBy('orden','asc');
    }
}
