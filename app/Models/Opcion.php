<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opcion extends Model
{
    protected $table='opciones';

    public function usuarios(){
           return $this->belongsToMany(User::class,'user_opcion')->withTimestamps();
    }

    public function modulo(){
           return $this->belongsTo(Modulo::class,'modulo_id','id');
    }
}
