<?php

namespace App\Http\Controllers\Admin\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\Institucion;
use App\Models\VinculoApi;
use App\Models\AccesoApi;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class EntesPublicosController extends Controller
{
    private function client()
    {
        return new Client([
            'timeout' => 30
        ]);
    }

    public function index()
    {
        $instituciones = Institucion::all();

        return view('admin.configuracion.entesPublicos.index', [
            'entes' => $instituciones
        ]);
    }

    // =========================
    // CONFIG API
    // =========================
    private function getApiConfig()
    {
        return AccesoApi::where('estatus', 1)->first();
    }

    private function getUrlApiEntes()
    {
        $vinculo = VinculoApi::where('id', 2)
            ->where('estatus', 1)
            ->first();

        return $vinculo?->url_api;
    }

    // =========================
    // TOKEN
    // =========================
    private function obtenerToken()
    {
        try {
            $api = $this->getApiConfig();

            if (!$api) {
                Log::warning('No hay configuración de API activa');
                return null;
            }

            $client = $this->client();

            $response = $client->post($api->url_token, [
                'auth' => [$api->client_id, $api->client_secret],
                'form_params' => [
                    'grant_type' => $api->grant_type,
                    'username'   => $api->usuario,
                    'password'   => $api->password,
                    'scope'      => $api->scope ?? ''
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            return $data['access_token'] ?? null;

        } catch (RequestException $e) {

            Log::error('Error obteniendo token', [
                'url' => $api->url_token ?? null,
                'mensaje' => $e->getMessage(),
                'response' => $e->hasResponse()
                    ? $e->getResponse()->getBody()->getContents()
                    : null
            ]);

            return null;

        } catch (\Exception $e) {

            Log::error('Error general obteniendo token', [
                'mensaje' => $e->getMessage()
            ]);

            return null;
        }
    }

    // =========================
    // IMPORTAR (GUARDA EN SESIÓN)
    // =========================
    public function importar()
    {
        try {

            $api = $this->getApiConfig();
            $url = $this->getUrlApiEntes();
            $token = $this->obtenerToken();

            if (!$api || !$url || !$token) {

                Log::warning('API no disponible', [
                    'api' => $api,
                    'url' => $url,
                    'token' => $token
                ]);

                return response()->json([
                    'ok' => false,
                    'mensaje' => 'API no disponible'
                ], 503);
            }

            $client = $this->client();

            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept' => 'application/json'
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!isset($data['entes_publicos_s3'])) {

                Log::error('Respuesta inválida de API', [
                    'response' => $data
                ]);

                return response()->json([
                    'ok' => false,
                    'mensaje' => 'Respuesta inválida de la API'
                ], 500);
            }

            session([
                'entes_api' => $data['entes_publicos_s3']
            ]);

            return response()->json([
                'ok' => true,
                'total' => count($data['entes_publicos_s3'])
            ]);

        } catch (RequestException $e) {

            Log::error('Error HTTP al consumir API', [
                'url' => $url ?? null,
                'mensaje' => $e->getMessage(),
                'response' => $e->hasResponse()
                    ? $e->getResponse()->getBody()->getContents()
                    : null
            ]);

            return response()->json([
                'ok' => false,
                'mensaje' => 'API no disponible'
            ], 500);

        } catch (\Exception $e) {

            Log::error('Error general en importar()', [
                'mensaje' => $e->getMessage(),
                'linea' => $e->getLine(),
                'archivo' => $e->getFile()
            ]);

            return response()->json([
                'ok' => false,
                'mensaje' => 'API no disponible'
            ], 500);
        }
    }

    // =========================
    // SINCRONIZAR (CON DETALLE)
    // =========================
    public function sincronizarEntes()
    {
        try {

            $apiEntes = collect(session('entes_api'));

            if ($apiEntes->isEmpty()) {
                return response()->json([
                    'ok' => false,
                    'mensaje' => 'No hay datos en memoria'
                ], 400);
            }

            $apiIds = $apiEntes->pluck('id')->toArray();
            $dbEntes = Institucion::whereNotNull('ente_publico_s3')->get();

            $nuevos = 0;
            $actualizados = 0;
            $eliminados = 0;

            // 🔥 DETALLE DE CAMBIOS
            $detalle = [
                'nuevos' => [],
                'actualizados' => [],
                'eliminados' => []
            ];

            foreach ($apiEntes as $enteApi) {

                $enteDB = Institucion::where('ente_publico_s3', $enteApi['id'])->first();

                if (!$enteDB) {

                    Institucion::create([
                        'nombre' => $enteApi['nombre'],
                        'ente_publico_s3' => $enteApi['id'],
                        'ambito_competencia' => false,
                        'estatus' => 1
                    ]);

                    $nuevos++;
                    $detalle['nuevos'][] = $enteApi['nombre'];

                } else {

                    $cambios = false;

                    if ($enteDB->nombre !== $enteApi['nombre']) {
                        $enteDB->nombre = $enteApi['nombre'];
                        $cambios = true;
                    }

                    if (!$enteDB->estatus) {
                        $enteDB->estatus = 1;
                        $cambios = true;
                    }

                    if ($cambios) {
                        $enteDB->save();
                        $actualizados++;
                        $detalle['actualizados'][] = $enteApi['nombre'];
                    }
                }
            }

            foreach ($dbEntes as $enteDB) {

                if (!in_array($enteDB->ente_publico_s3, $apiIds)) {

                    if ($enteDB->estatus) {
                        $enteDB->update(['estatus' => 0]);
                        $eliminados++;
                        $detalle['eliminados'][] = $enteDB->nombre;
                    }
                }
            }

            return response()->json([
                'ok' => true,
                'mensaje' => 'Sincronización completada',
                'nuevos' => $nuevos,
                'actualizados' => $actualizados,
                'eliminados' => $eliminados,
                'detalle' => $detalle
            ]);

        } catch (\Exception $e) {

            Log::error('Error en sincronizarEntes()', [
                'mensaje' => $e->getMessage()
            ]);

            return response()->json([
                'ok' => false,
                'mensaje' => 'Error al sincronizar'
            ], 500);
        }
    }
}