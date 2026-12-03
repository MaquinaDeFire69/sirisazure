<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServidoresPublico extends Model
{
    protected $table='servidores_publicos';

    public function sanciones(){
           return $this->hasMany(SancionesServidor::class,'servidor_publico_id','id');
    }

    public function institucion(){
           return $this->belongsTo(Institucion::class,'institucion_id','id');
    }

    public function acuse(){
           return $this->belongsTo(Acuse::class,'acuse_id','id');
    }
}
