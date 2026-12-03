<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acuse extends Model
{
    protected $table = 'acuses';

    protected $fillable = [
        'institucion_id',
        'periodo_id',
        'descripcion',
        'validacion_acuse',
        'total_sp_no_graves',
        'total_sp_graves',
        'total_pf_graves',
        'total_pm_graves',
        'total_registros',
        'fecha_registro_s3',
        'fecha_reporte_acuse',
        'estado_reporte_acuse',
        'tipo_acuse',
        'estatus',
    ];

    protected $casts = [
        'fecha_registro_s3' => 'date',
        'fecha_reporte_acuse' => 'date',
        'estatus' => 'boolean',
    ];

    public function institucion(){
        return $this->belongsTo(Institucion::class, 'institucion_id', 'id');
    }

    public function periodo(){
        return $this->belongsTo(Periodo::class, 'periodo_id', 'id');
    }

    public function servidorespublicos(){
        return $this->hasMany(ServidoresPublico::class, 'acuse_id', 'id');
    }

    public function personasfisicas(){
        return $this->hasMany(PersonasFisica::class, 'acuse_id', 'id');
    }

    public function personasmorales(){
        return $this->hasMany(PersonasMoral::class, 'acuse_id', 'id');
    }
}