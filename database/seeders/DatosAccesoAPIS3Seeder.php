<?php

namespace Database\Seeders;

use App\Models\AccesoApi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatosAccesoAPIS3Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accesoApi= new AccesoApi();
        $accesoApi->id='1';
        $accesoApi->grant_type='password';
        $accesoApi->url_token=config('services.api_s3sli.dominio').'oauth/token';
        $accesoApi->client_id=config('services.api_s3sli.client_id');
        $accesoApi->client_secret=config('services.api_s3sli.client_secret');
        $accesoApi->usuario=config('services.api_s3sli.email');
        $accesoApi->password=config('services.api_s3sli.password');
        $accesoApi->scope='';
        $accesoApi->estatus='1';
        $accesoApi->created_at=date("Y-m-d H:i:s");
        $accesoApi->save();

    }
}
