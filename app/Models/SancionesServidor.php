<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SancionesServidor extends Model
{
	protected $table='sanciones_servidores';

    public function servidorpublico(){
           return $this->belongsTo(ServidoresPublico::class,'servidor_publico_id','id');
    }
}
