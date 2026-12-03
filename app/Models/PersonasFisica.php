<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonasFisica extends Model
{
    protected $table='personas_fisicas';

    public function sanciones(){
           return $this->hasMany(SancionesFisica::class,'persona_fisica_id','id');
    }

    public function institucion(){
           return $this->belongsTo(Institucion::class,'institucion_id','id');
    }

    public function acuse(){
           return $this->belongsTo(Acuse::class,'acuse_id','id');
    }

}
