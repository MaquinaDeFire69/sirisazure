<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonasMoral extends Model
{
    protected $table='personas_morales';

    public function sanciones(){
           return $this->hasMany(SancionesMoral::class,'persona_moral_id','id');
    }

    public function institucion(){
           return $this->belongsTo(Institucion::class,'institucion_id','id');
    }

    public function acuse(){
           return $this->belongsTo(Acuse::class,'acuse_id','id');
    }

}
