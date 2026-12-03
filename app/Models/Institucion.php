<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institucion extends Model
{
	protected $table='instituciones';
       protected $fillable = [
              'nombre',
              'ente_publico_s3',
              'ambito_competencia',
              'estatus'
              ];

    public function usuarios(){
        return $this->hasMany(Institucion::class,'institucion_id','id');
    }

    public function acuses(){
           return $this->hasMany(Acuse::class,'institucion_id','id');
    }

    public function servidorespublicos(){
           return $this->hasMany(ServidoresPublico::class,'institucion_id','id');
    }

    public function personasfisicas(){
           return $this->hasMany(PersonasFisica::class,'institucion_id','id');
    }

    public function personasmorales(){
           return $this->hasMany(PersonasMoral::class,'institucion_id','id');
    }

}
