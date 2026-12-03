<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccesoApi extends Model
{
    protected $table='accesos_apis';

    // Permite la asignación masiva de tus campos
    protected $fillable = [
        'grant_type',
        'url_token',
        'client_id',
        'client_secret',
        'usuario',
        'password',
    ];

    // Activa el cifrado automático para el client_secret
    protected $casts = [
        'client_secret' => 'encrypted',
        'password' => 'encrypted',
    ];

    public function vinculosapis(){
        return $this->hasMany(VinculoApi::class,'acceso_api_id','id');
    }
}
