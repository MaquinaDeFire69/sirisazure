<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SancionesMoral extends Model
{
	protected $table='sanciones_morales';

    public function personamoral(){
           return $this->belongsTo(PersonasMoral::class,'persona_moral_id','id');
    }
}
