<?php

namespace Database\Seeders;

use App\Models\Opcion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OpcionesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $opcion= new Opcion();
        $opcion->id=1;
        $opcion->modulo_id=4;
        $opcion->nombre='Periodo informado';
        $opcion->vinculo='periodo-informado';
        $opcion->permiso='ver.periodo.informado.administrador';
        $opcion->orden='1';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=2;
        $opcion->modulo_id=4;
        $opcion->nombre='Entes públicos';
        $opcion->vinculo='informe-ente';
        $opcion->permiso='ver.entes.publicos.administrador';
        $opcion->orden='2';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=3;
        $opcion->modulo_id=7;
        $opcion->nombre='Reportes';
        $opcion->vinculo='listadosancionados';
        $opcion->permiso='ver.reportes.sancionados.administrador';
        $opcion->orden='1';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=4;
        $opcion->modulo_id=7;
        $opcion->nombre='Reportes';
        $opcion->vinculo='enlace.listadosancionados';
        $opcion->permiso='ver.reportes.sancionados.enlace';
        $opcion->orden='2';
        $opcion->ambito='2';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=5;
        $opcion->modulo_id=8;
        $opcion->nombre='Periodos informes';
        $opcion->vinculo='configuracion.periodo-informe';
        $opcion->permiso='gestionar.periodos.informes.administrador';
        $opcion->orden='1';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=6;
        $opcion->modulo_id=8;
        $opcion->nombre='Plazos informes';
        $opcion->vinculo='configuracion.plazo-informe';
        $opcion->permiso='gestionar.plazos.informes.administrador';
        $opcion->orden='2';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=7;
        $opcion->modulo_id=8;
        $opcion->nombre='Entes públicos';
        $opcion->vinculo='configuracion.entes-publicos';
        $opcion->permiso='gestionar.entes.publicos.administrador';
        $opcion->orden='3';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=8;
        $opcion->modulo_id=8;
        $opcion->nombre='Usuarios enlaces';
        $opcion->vinculo='listadousersenlaces';
        $opcion->permiso='gestionar.usuarios.enlaces.administrador';
        $opcion->orden='4';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=9;
        $opcion->modulo_id=9;
        $opcion->nombre='Usuarios sistema';
        $opcion->vinculo='listadousuarios';
        $opcion->permiso='gestionar.usuarios.sistema.administrador';
        $opcion->orden='1';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

        $opcion= new Opcion();
        $opcion->id=10;
        $opcion->modulo_id=9;
        $opcion->nombre='Menú sistema';
        $opcion->vinculo='listadomodulos';
        $opcion->permiso='gestionar.menu.sistema.administrador';
        $opcion->orden='2';
        $opcion->ambito='3';
        $opcion->estatus='1';
        $opcion->created_at=date("Y-m-d H:i:s");
        $opcion->save();

    }
}
