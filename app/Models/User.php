<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'institucion_id',
        'name',
        'email',
        'password',
        'tipo',
        'subtipo',
        'estatus',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function modulos(){
           return $this->belongsToMany(Modulo::class,'user_modulo')
           ->orderBy('modulos.orden','asc')
           ->withTimestamps();
    }

    public function opciones(){
           return $this->belongsToMany(Opcion::class,'user_opcion')
           ->orderBy('opciones.orden','asc')
           ->withTimestamps();
    }

    public function institucion(){
           return $this->belongsTo(Institucion::class,'institucion_id','id');
    }

    public function verificarPermiso($permiso,$recurso) {

        if ($recurso==1)
            return $this->modulos()->where('permiso', $permiso)->exists();
        elseif ($recurso==2)
            return $this->opciones()->where('permiso', $permiso)->exists();
    }

}
