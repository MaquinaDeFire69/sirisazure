<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SancionesFisica extends Model
{
	protected $table='sanciones_fisicas';

    public function personafisica(){
           return $this->belongsTo(PersonasFisica::class,'persona_fisica_id','id');
    }

}
