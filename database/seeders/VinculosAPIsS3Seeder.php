<?php

namespace Database\Seeders;

use App\Models\VinculoApi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VinculosAPIsS3Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $vinculoApi= new VinculoApi();
        $vinculoApi->id='1';
        $vinculoApi->acceso_api_id='1';
        $vinculoApi->descripcion_api='API S3 Usuarios';
        $vinculoApi->url_api=config('services.api_s3sli.dominio').'api/s3/usuarios';
        $vinculoApi->estatus='1';
        $vinculoApi->created_at=date("Y-m-d H:i:s");
        $vinculoApi->save();

        $vinculoApi= new VinculoApi();
        $vinculoApi->id='2';
        $vinculoApi->acceso_api_id='1';
        $vinculoApi->descripcion_api='API S3 Entes públicos';
        $vinculoApi->url_api=config('services.api_s3sli.dominio').'api/s3/entespublicos';
        $vinculoApi->estatus='1';
        $vinculoApi->created_at=date("Y-m-d H:i:s");
        $vinculoApi->save();

        $vinculoApi= new VinculoApi();
        $vinculoApi->id='3';
        $vinculoApi->acceso_api_id='1';
        $vinculoApi->descripcion_api='API S3 Servidores públicos faltas graves';
        $vinculoApi->url_api=config('services.api_s3sli.dominio').'api/s3/spfaltasgraves';
        $vinculoApi->estatus='1';
        $vinculoApi->created_at=date("Y-m-d H:i:s");
        $vinculoApi->save();

        $vinculoApi= new VinculoApi();
        $vinculoApi->id='4';
        $vinculoApi->acceso_api_id='1';
        $vinculoApi->descripcion_api='API S3 Servidores públicos faltas no graves';
        $vinculoApi->url_api=config('services.api_s3sli.dominio').'api/s3/spfaltasnograves';
        $vinculoApi->estatus='1';
        $vinculoApi->created_at=date("Y-m-d H:i:s");
        $vinculoApi->save();

        $vinculoApi= new VinculoApi();
        $vinculoApi->id='5';
        $vinculoApi->acceso_api_id='1';
        $vinculoApi->descripcion_api='API S3 Personas físicas faltas graves';
        $vinculoApi->url_api=config('services.api_s3sli.dominio').'api/s3/pffaltasgraves';
        $vinculoApi->estatus='1';
        $vinculoApi->created_at=date("Y-m-d H:i:s");
        $vinculoApi->save();

        $vinculoApi= new VinculoApi();
        $vinculoApi->id='6';
        $vinculoApi->acceso_api_id='1';
        $vinculoApi->descripcion_api='API S3 Personas morales faltas graves';
        $vinculoApi->url_api=config('services.api_s3sli.dominio').'api/s3/pmfaltasgraves';
        $vinculoApi->estatus='1';
        $vinculoApi->created_at=date("Y-m-d H:i:s");
        $vinculoApi->save();

    }
}
