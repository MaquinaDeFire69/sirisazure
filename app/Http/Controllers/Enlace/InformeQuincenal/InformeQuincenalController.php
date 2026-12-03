<?php

namespace App\Http\Controllers\Enlace\InformeQuincenal;

use App\Http\Controllers\Controller;
use App\Models\Acuse;
use App\Models\Periodo;
use App\Models\ServidoresPublico;
use App\Models\PersonasFisica;
use App\Models\PersonasMoral;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class InformeQuincenalController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Mapear ID de ente público dinámicamente según el usuario autenticado
        $institucionId = $user->institucion_id;
        $entePublicoS3Id = (string) ($user->institucion->ente_publico_s3_id ?? $user->institucion_id);

        // Subtipo de usuario (1 = Falta Grave / TJA, 2 = Falta No Grave)
        $subtipoUser = $user->subtipo ?? (str_ends_with(strtolower($user->email ?? ''), '@tjaaqroo.gob.mx') ? 1 : 2);
        $esFaltaGrave = ($subtipoUser == 1);

        $hoy = Carbon::now();

        // Obtener todos los períodos activos
        $periodos = Periodo::where('estatus', true)
            ->orderBy('fecha_inicial', 'asc')
            ->get();

        $periodosCompletadosIds = Acuse::where('institucion_id', $institucionId)
            ->pluck('periodo_id')
            ->toArray();

        // Determinar el período dinámico según la selección del usuario o la fecha actual
        $periodoSeleccionadoId = $request->query('periodo_id');
        
        if ($periodoSeleccionadoId) {
            $periodoActual = $periodos->firstWhere('id', $periodoSeleccionadoId);
        } else {
            $periodoActual = $periodos->firstWhere('fecha_inicial', '<=', $hoy) ?? $periodos->first();
        }

        $bloqueado = false;
        $listaPeriodos = $periodos->map(function ($periodo) use (&$bloqueado, $periodosCompletadosIds, $hoy) {
            $fInicial = Carbon::parse($periodo->fecha_inicial);
            $fFinal   = Carbon::parse($periodo->fecha_final);

            $completado  = in_array($periodo->id, $periodosCompletadosIds);
            $esBloqueado = $bloqueado;

            if (!$completado) {
                $bloqueado = true;
            }

            return [
                'id'            => $periodo->id,
                'descripcion'   => $periodo->descripcion,
                'ejercicio'     => $periodo->ejercicio,
                'quincena'      => $periodo->quincena,
                'fecha_inicial' => $fInicial->format('d/m/Y'),
                'fecha_final'   => $fFinal->format('d/m/Y'),
                'texto_rango'   => $fInicial->format('d') . ' al ' . $fFinal->format('d M, Y'),
                'completado'    => $completado,
                'bloqueado'     => $esBloqueado,
                'es_vigente'    => $hoy->between($fInicial, $fFinal),
            ];
        });

        // Colecciones para renderizar en las tablas
        $entesPublicosS3    = collect();
        $servidoresPublicos = collect();
        $personasFisicas    = collect();
        $personasMorales    = collect();

        $token = $this->obtenerSirisToken();

        if ($token && $periodoActual) {
            try {
                $dominio = rtrim(env('APP_API3SLI_DOMINIO', 'https://apisli.sesaeqroo.gob.mx'), '/');

                $client = new Client([
                    'base_uri' => $dominio,
                    'verify'   => false,
                    'timeout'  => 8.0,
                    'headers'  => [
                        'Authorization' => 'Bearer ' . $token,
                        'Accept'        => 'application/json',
                    ],
                ]);

                $fechaInicial = Carbon::parse($periodoActual->fecha_inicial)->format('Y-m-d');
                $fechaFinal   = Carbon::parse($periodoActual->fecha_final)->format('Y-m-d');

                $payloadPeticion = [
                    'ente_publico'  => $entePublicoS3Id,
                    'fecha_inicial' => $fechaInicial,
                    'fecha_final'   => $fechaFinal,
                ];

                if ($esFaltaGrave) {
                    // Servidores Públicos Graves
                    $resSP = $client->post('/api/s3/spfaltasgraves', ['json' => $payloadPeticion]);
                    $datosSP = json_decode($resSP->getBody()->getContents(), true);
                    $servidoresPublicos = collect($datosSP['servidores_faltas_graves_s3'] ?? $datosSP['data'] ?? []);
                    
                    // Personas Físicas
                    $resPF = $client->post('/api/s3/pffaltasgraves', ['json' => $payloadPeticion]);
                    $datosPF = json_decode($resPF->getBody()->getContents(), true);
                    $personasFisicas = collect($datosPF['personas_fisicas_faltas_graves_s3'] ?? $datosPF['data'] ?? []);

                    // Personas Morales
                    $resPM = $client->post('/api/s3/pmfaltasgraves', ['json' => $payloadPeticion]);
                    $datosPM = json_decode($resPM->getBody()->getContents(), true);
                    $personasMorales = collect($datosPM['personas_morales_faltas_graves_s3'] ?? $datosPM['data'] ?? []);
                } else {
                    // Servidores Públicos No Graves
                    $resSP = $client->post('/api/s3/spfaltasnograves', ['json' => $payloadPeticion]);
                    $datosSP = json_decode($resSP->getBody()->getContents(), true);
                    $servidoresPublicos = collect($datosSP['servidores_faltas_nograves_s3'] ?? $datosSP['data'] ?? []);
                }

            } catch (GuzzleException $e) {
                Log::error('Excepción GuzzleHttp al consultar API S3 SESA: ' . $e->getMessage());
            } catch (\Exception $e) {
                Log::error('Excepción al procesar datos API S3 SESA: ' . $e->getMessage());
            }
        }

        return view('enlace.informeQuincenal.index', compact(
            'listaPeriodos',
            'periodoActual',
            'entesPublicosS3',
            'servidoresPublicos',
            'personasFisicas',
            'personasMorales',
            'esFaltaGrave',
            'subtipoUser'
        ));
    }

    public function enviar(Request $request)
    {
        $request->validate([
            'periodo_id' => 'required|exists:periodos,id',
        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();
            $institucionId = $user->institucion_id;
            $periodoId = $request->input('periodo_id');
            $entePublicoS3Id = (string) ($user->institucion->ente_publico_s3_id ?? $user->institucion_id);

            $subtipoUser = $user->subtipo ?? (str_ends_with(strtolower($user->email ?? ''), '@tjaaqroo.gob.mx') ? 1 : 2);
            $esFaltaGrave = ($subtipoUser == 1);

            // 1. Validar si ya existe un acuse generado
            $existeAcuse = Acuse::where('institucion_id', $institucionId)
                ->where('periodo_id', $periodoId)
                ->first();

            if ($existeAcuse) {
                return response()->json([
                    'status'  => 'warning',
                    'success' => false,
                    'message' => 'El informe quincenal para este periodo ya fue enviado anteriormente.'
                ], 400);
            }

            // 2. Obtener fechas del período para consultar la API
            $periodoActual = Periodo::find($periodoId);
            $fechaInicial  = Carbon::parse($periodoActual->fecha_inicial)->format('Y-m-d');
            $fechaFinal    = Carbon::parse($periodoActual->fecha_final)->format('Y-m-d');
            $fechaHoy      = Carbon::now()->format('Y-m-d');

            // Generar la Cadena Digital Única SHA-256 para validación por QR
            $cadenaUnica = hash('sha256', "SESAEQROO|S3|{$institucionId}|{$periodoId}|" . now()->toIso8601String() . '|' . Str::random(16));

            // 3. Crear el registro cabecera del Acuse
            $acuse = Acuse::create([
                'institucion_id'       => $institucionId,
                'periodo_id'           => $periodoId,
                'descripcion'          => 'Informe quincenal generado correctamente',
                'validacion_acuse'     => $cadenaUnica, // Hash SHA-256 generado
                'total_sp_no_graves'   => $request->input('total_sp_no_graves', 0),
                'total_sp_graves'      => $request->input('total_sp_graves', 0),
                'total_pf_graves'      => $request->input('total_pf_graves', 0),
                'total_pm_graves'      => $request->input('total_pm_graves', 0),
                'total_registros'      => $request->input('total_registros', 0),
                'fecha_registro_s3'    => $fechaHoy,
                'fecha_reporte_acuse'  => $fechaHoy,
                'estado_reporte_acuse' => 1,
                'tipo_acuse'           => $subtipoUser,
                'estatus'              => true,
            ]);

            // 4. Consultar nuevamente la API S3 para extraer el detalle de las personas a guardar
            $token = $this->obtenerSirisToken();

            if ($token) {
                $dominio = rtrim(env('APP_API3SLI_DOMINIO', 'https://apisli.sesaeqroo.gob.mx'), '/');

                $client = new Client([
                    'base_uri' => $dominio,
                    'verify'   => false,
                    'timeout'  => 10.0,
                    'headers'  => [
                        'Authorization' => 'Bearer ' . $token,
                        'Accept'        => 'application/json',
                    ],
                ]);

                $payloadPeticion = [
                    'ente_publico'  => $entePublicoS3Id,
                    'fecha_inicial' => $fechaInicial,
                    'fecha_final'   => $fechaFinal,
                ];

                if ($esFaltaGrave) {
                    // A) Servidores Públicos - Faltas Graves
                    $resSP = $client->post('/api/s3/spfaltasgraves', ['json' => $payloadPeticion]);
                    $datosSP = json_decode($resSP->getBody()->getContents(), true);
                    $listaSP = $datosSP['servidores_faltas_graves_s3'] ?? $datosSP['data'] ?? [];

                    foreach ($listaSP as $sp) {
                        $tipoSancion = $sp['sancionesServidorPublico'][0]['nombreSanciones'] ?? 'SANCIONADO';
                        $idRefS3     = $sp['id'] ?? $sp['_id'] ?? $sp['idS3'] ?? $sp['id_s3'] ?? $sp['expedienteFalta'] ?? 'S3-'.uniqid();

                        ServidoresPublico::create([
                            'acuse_id'         => $acuse->id,
                            'institucion_id'   => $institucionId,
                            'id_referencia_s3' => $idRefS3, // <-- SE AÑADE EL ID REFERENCIA S3
                            'nombre'           => trim($sp['nombresSancionado'] ?? ''),
                            'primer_apellido'  => trim($sp['primerApellidoSancionado'] ?? ''),
                            'segundo_apellido' => trim($sp['segundoApellidoSansionado'] ?? ''),
                            'expediente'       => $sp['expedienteFalta'] ?? null,
                            'falta_cometida'   => $sp['faltaCometida'] ?? 'GRAVE',
                            'tipo_sancion'     => $tipoSancion,
                        ]);
                    }

                    // B) Personas Físicas - Faltas Graves
                    $resPF = $client->post('/api/s3/pffaltasgraves', ['json' => $payloadPeticion]);
                    $datosPF = json_decode($resPF->getBody()->getContents(), true);
                    $listaPF = $datosPF['personas_fisicas_faltas_graves_s3'] ?? $datosPF['data'] ?? [];

                    foreach ($listaPF as $pf) {
                        $tipoSancion = $pf['sancionesPersonaFisica'][0]['nombreSanciones'] ?? 'SANCIONADO';
                        $idRefS3     = $pf['id'] ?? $pf['_id'] ?? $pf['idS3'] ?? $pf['id_s3'] ?? $pf['expedienteFalta'] ?? 'S3-'.uniqid();

                        PersonasFisica::create([
                            'acuse_id'         => $acuse->id,
                            'institucion_id'   => $institucionId,
                            'id_referencia_s3' => $idRefS3,
                            'nombre'           => trim($pf['nombresSancionado'] ?? ''),
                            'primer_apellido'  => trim($pf['primerApellidoSancionado'] ?? ''),
                            'segundo_apellido' => trim($pf['segundoApellidoSansionado'] ?? ''),
                            'expediente'       => $pf['expedienteFalta'] ?? null,
                            'falta_cometida'   => $pf['faltaCometida'] ?? 'GRAVE',
                            'tipo_sancion'     => $tipoSancion,
                        ]);
                    }

                    // C) Personas Morales - Faltas Graves
                    $resPM = $client->post('/api/s3/pmfaltasgraves', ['json' => $payloadPeticion]);
                    $datosPM = json_decode($resPM->getBody()->getContents(), true);
                    $listaPM = $datosPM['personas_morales_faltas_graves_s3'] ?? $datosPM['data'] ?? [];

                    foreach ($listaPM as $pm) {
                        $tipoSancion = $pm['sancionesPersonaMoral'][0]['nombreSanciones'] ?? 'SANCIONADO';
                        $idRefS3     = $pm['id'] ?? $pm['_id'] ?? $pm['idS3'] ?? $pm['id_s3'] ?? $pm['expedienteFalta'] ?? 'S3-'.uniqid();

                        PersonasMoral::create([
                            'acuse_id'            => $acuse->id,
                            'institucion_id'      => $institucionId,
                            'id_referencia_s3'    => $idRefS3,
                            'nombre_razon_social' => trim($pm['razonSocial'] ?? $pm['nombreRazonSocial'] ?? ''),
                            'expediente'          => $pm['expedienteFalta'] ?? null,
                            'falta_cometida'      => $pm['faltaCometida'] ?? 'GRAVE',
                            'tipo_sancion'        => $tipoSancion,
                        ]);
                    }

                } else {
                    // D) Servidores Públicos - Faltas No Graves
                    $resSP = $client->post('/api/s3/spfaltasnograves', ['json' => $payloadPeticion]);
                    $datosSP = json_decode($resSP->getBody()->getContents(), true);
                    $listaSP = $datosSP['servidores_faltas_nograves_s3'] ?? $datosSP['data'] ?? [];

                    foreach ($listaSP as $sp) {
                        $tipoSancion = $sp['sancionesServidorPublico'][0]['nombreSanciones'] ?? 'SANCIONADO';
                        $idRefS3     = $sp['id'] ?? $sp['_id'] ?? $sp['idS3'] ?? $sp['id_s3'] ?? $sp['expedienteFalta'] ?? 'S3-'.uniqid();

                        ServidoresPublico::create([
                            'acuse_id'         => $acuse->id,
                            'institucion_id'   => $institucionId,
                            'ente_publico_s3'  => $entePublicoS3Id, // <-- AGREGAR ESTA LÍNEA
                            'id_referencia_s3' => $idRefS3,
                            'fecha_resolucion' => $sp['fechaResolucion'] ?? $sp['sancionesServidorPublico'][0]['fechaResolucion'] ?? $fechaHoy,
                            'fecha'            => $fechaHoy,
                            'nombre'           => trim($sp['nombresSancionado'] ?? ''),
                            'primer_apellido'  => trim($sp['primerApellidoSancionado'] ?? ''),
                            'segundo_apellido' => trim($sp['segundoApellidoSansionado'] ?? ''),
                            'expediente'       => $sp['expedienteFalta'] ?? null,
                            'falta_cometida'   => $sp['faltaCometida'] ?? 'NO GRAVE',
                            'tipo_sancion'     => $tipoSancion,
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'success' => true,
                'message' => 'El informe quincenal ha sido generado y enviado correctamente.',
                'data'    => $acuse
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar informe quincenal: ' . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'success' => false,
                'message' => 'Ocurrió un error interno al intentar guardar el informe: ' . $e->getMessage()
            ], 500);
        }
    }

    private function obtenerSirisToken(): ?string
    {
        $cacheKey = 'siris_oauth_access_token';

        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            $dominio      = rtrim(env('APP_API3SLI_DOMINIO', 'https://apisli.sesaeqroo.gob.mx'), '/');
            $clientId     = env('APP_API3SLI_CLIENT_ID');
            $clientSecret = env('APP_API3SLI_CLIENT_SECRET');
            $username     = env('APP_API3SLI_USERNAME');
            $password     = env('APP_API3SLI_PASSWORD');

            $client = new Client([
                'base_uri' => $dominio,
                'verify'   => false,
            ]);

            $response = $client->post('/oauth/token', [
                'form_params' => [
                    'grant_type'    => 'password',
                    'client_id'     => $clientId,
                    'client_secret' => $clientSecret,
                    'username'      => $username,
                    'password'      => $password,
                ],
                'headers' => [
                    'Accept' => 'application/json',
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody()->getContents(), true);
                $token = $data['access_token'] ?? null;

                if ($token) {
                    Cache::put($cacheKey, $token, now()->addMinutes(50));
                    return $token;
                }
            }
        } catch (GuzzleException $e) {
            Log::error('Excepción Guzzle al solicitar Token SESA S3: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Excepción general al solicitar Token SESA S3: ' . $e->getMessage());
        }

        return null;
    }
}