<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Periodo;
use App\Models\PlazosPeriodo;

class EjecutarRegistroPeriodosInformes extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:ejecutar-registro-periodos-informes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Registro de peridos quincenales para el sistema SIRIS';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //Para obtener los nombres de los meses en español configuramos el idioma
        Carbon::setLocale('es');

        //Obtenemos el año actual
        $anioActual = now()->year;
        $this->info("Iniciando la generación de periodos para el ejercicio: {$anioActual}");

        //Obtenemos los plazos en días para entregar un reporte en un periodo quincenal
        $plazoDatos=PlazosPeriodo::where('estatus','=',1)->first();

        if(isset($plazoDatos) && $plazoDatos->plazo_dias)
        {
          $plazoReporte=$plazoDatos->plazo_dias;
        }
        else
        {
          $plazoReporte=0;
        }

        $insertados = 0;
        $omitidos = 0;

        //Recorremos los 12 meses del año (Enero=1, Diciembre=12)
        for ($mes=1;$mes<=12;$mes++) {

            $fechaBase = Carbon::create($anioActual,$mes,1);
            $mesTexto = strtoupper($fechaBase->isoFormat('MMMM')); // Ej: "ENERO"

            // --- PROCESAR LAS 2 QUINCENAS DEL MES ---
            for ($quincena = 1; $quincena <= 2; $quincena++) {

                if ($quincena == 1) {
                    $fechaInicial = $fechaBase->copy()->startOfMonth(); // Día 01
                    $fechaFinal = $fechaBase->copy()->day(15);          // Día 15
                } else {
                    $fechaInicial = $fechaBase->copy()->day(16);          // Día 16
                    $fechaFinal = $fechaBase->copy()->endOfMonth();       // Último día
                }

                // Obtenemos la fecha inicial de reporte
                $fechaReporteInicial = $fechaInicial->copy();

                // Calcular fecha final de reporte sumando el plazo en días para realizar el reporte
                $fechaReporteFinal = $fechaFinal->copy()->addDays($plazoReporte);

                // Construir la descripción en mayúsculas (Ej: "ENERO 01 AL 15 DE 2026")
                $diaIn = $fechaInicial->format('d');
                $diaFi = $fechaFinal->format('d');
                $descripcion = "{$mesTexto} {$diaIn} AL {$diaFi} DE {$anioActual}";

                // 4. Validar usando Eloquent si ya existe el registro
                $existe = Periodo::where('ejercicio', $anioActual)
                    ->where('mes', $mes)
                    ->where('quincena', $quincena)
                    ->exists();

                if ($existe) {
                    $omitidos++;
                    continue;
                }

                // 5. Inserción de datos utilizando una nueva instancia del Modelo
                try {
                    $periodo = new Periodo();

                    $periodo->descripcion           = $descripcion;
                    $periodo->ejercicio             = $anioActual;
                    $periodo->mes                   = $mes;
                    $periodo->quincena              = $quincena;
                    $periodo->fecha_inicial         = $fechaInicial->format('Y-m-d');
                    $periodo->fecha_final           = $fechaFinal->format('Y-m-d');
                    $periodo->fecha_reporte_inicial = $fechaReporteInicial->format('Y-m-d');
                    $periodo->fecha_reporte_final   = $fechaReporteFinal->format('Y-m-d');
                    $periodo->estatus               = true; // Eloquent lo mapea al boolean de PostgreSQL

                    // Guarda el registro. Eloquent añade automáticamente 'created_at' y 'updated_at'
                    $periodo->save();

                    $insertados++;

                } catch (\Exception $e) {
                    Log::error("Error al insertar periodo quincenal {$descripcion} con Eloquent: " . $e->getMessage());
                    $this->error("Error en quincena {$quincena} del mes {$mes}: " . $e->getMessage());
                }
            }
        }

        // Resumen en consola y logs
        Log::info("Automatización de Ejercicio finalizada con Eloquent. Creados: {$insertados}, Omitidos: {$omitidos}.");
        $this->info("¡Proceso completado! Se registraron {$insertados} nuevos periodos y se omitieron {$omitidos}.");

        return Command::SUCCESS;

    }
}
