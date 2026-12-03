<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VinculoApi extends Model
{
    protected $table = 'vinculos_apis';

    public function accesoApi()
    {
        return $this->belongsTo(AccesoApi::class, 'acceso_api_id', 'id');
    }
}
