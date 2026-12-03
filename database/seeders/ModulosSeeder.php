<?php

namespace Database\Seeders;

use App\Models\Modulo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModulosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $modulo= new Modulo();
        $modulo->id=1;
        $modulo->nombre='Mi Cuenta';
        $modulo->icono='bi bi-shield-lock';
        $modulo->vinculo='admin.cambiarcontra';
        $modulo->permiso='gestionar.password.usuario';
        $modulo->orden='1';
        $modulo->tipo='2';
        $modulo->ambito='1';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=2;
        $modulo->nombre='Panel informativo';
        $modulo->icono='bi bi-columns-gap';
        $modulo->vinculo='panel-informativo';
        $modulo->permiso='ver.panel.informativo.administrador';
        $modulo->orden='2';
        $modulo->tipo='2';
        $modulo->ambito='3';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=3;
        $modulo->nombre='Panel informativo';
        $modulo->icono='bi bi-columns-gap';
        $modulo->vinculo='enlace.panel-informativo';
        $modulo->permiso='ver.panel.informativo.enlace';
        $modulo->orden='3';
        $modulo->tipo='2';
        $modulo->ambito='2';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=4;
        $modulo->nombre='Informe quincenal';
        $modulo->icono='bi bi-file-earmark-medical-fill';
        $modulo->vinculo=NULL;
        $modulo->permiso=NULL;
        $modulo->orden='4';
        $modulo->tipo='1';
        $modulo->ambito='3';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=5;
        $modulo->nombre='Informe quincenal';
        $modulo->icono='bi bi-file-earmark-medical-fill';
        $modulo->vinculo='enlace.informe_quincenal';
        $modulo->permiso='generar.informe.quincenal.enlace';
        $modulo->orden='5';
        $modulo->tipo='2';
        $modulo->ambito='2';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=6;
        $modulo->nombre='Consultar informes';
        $modulo->icono='bi bi-folder2-open';
        $modulo->vinculo='enlace.consultar_informe';
        $modulo->permiso='ver.informes.enlace';
        $modulo->orden='6';
        $modulo->tipo='2';
        $modulo->ambito='2';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=7;
        $modulo->nombre='Sancionados';
        $modulo->icono='bi bi-person-fill-slash';
        $modulo->vinculo=NULL;
        $modulo->permiso=NULL;
        $modulo->orden='7';
        $modulo->tipo='1';
        $modulo->ambito='1';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=8;
        $modulo->nombre='Configuración';
        $modulo->icono='bi bi-gear-fill';
        $modulo->vinculo=NULL;
        $modulo->permiso=NULL;
        $modulo->orden='8';
        $modulo->tipo='1';
        $modulo->ambito='3';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

        $modulo= new Modulo();
        $modulo->id=9;
        $modulo->nombre='Administración';
        $modulo->icono='bi bi-person-gear';
        $modulo->vinculo=NULL;
        $modulo->permiso=NULL;
        $modulo->orden='9';
        $modulo->tipo='1';
        $modulo->ambito='3';
        $modulo->estatus='1';
        $modulo->created_at=date("Y-m-d H:i:s");
        $modulo->save();

    }
}
