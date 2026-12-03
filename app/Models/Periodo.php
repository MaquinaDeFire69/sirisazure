<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periodo extends Model
{
    protected $table='periodos';

    public function acuses(){
           return $this->hasMany(Acuse::class,'periodo_id','id');
    }
}
