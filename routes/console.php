<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//Comando personalizado para el registro de periodos quincenales, MODULO: Configuración, OPCIÓN: Periodos informes, Se ejecutará de forma automática el 1 de Enero de cada año a las 00:05 AM
Schedule::command('app:ejecutar-registro-periodos-informes')->yearly();
