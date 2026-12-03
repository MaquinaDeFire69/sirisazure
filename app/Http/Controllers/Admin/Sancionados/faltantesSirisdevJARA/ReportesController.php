<?php
//Creado por Arturo Rangel

namespace App\Http\Controllers\Admin\Sancionados;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ServidoresPublico;
use App\Models\PersonasFisica;
use App\Models\PersonasMoral;
use App\Models\Institucion;
use App\Models\Periodo;

class ReportesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // 1. OBTENER DATOS PARA LOS SELECTS DEL FILTRO DESDE LA BD 
        $periodos = Periodo::pluck('descripcion')->toArray();
        $entes = Institucion::where('estatus', 1)->pluck('nombre')->toArray();
        $tipos = [
            'Persona Física',
            'Persona Moral',
            'Persona servidora Pública'
        ];

        // 2. CAPTURAR LOS PARÁMETROS DE BÚSQUEDA
        $filtroTipo = $request->input('sancionado');
        $filtroEnte = $request->input('ente');
        $filtroPeriodo = $request->input('periodo');

        // Colección vacía donde iremos metiendo a los sancionados
        $sancionados = collect();

        // 3. CONSULTAR PERSONAS SERVIDORAS PÚBLICAS
        if (!$filtroTipo || $filtroTipo == 'Persona servidora Pública') {
            $querySP = ServidoresPublico::with(['institucion', 'sanciones', 'acuse.periodo']);
            
            $this->aplicarFiltrosQuery($querySP, $filtroEnte, $filtroPeriodo);

            $sp = $querySP->get()->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'expediente' => $item->expediente ?? 'S/N',
                    'nombre'     => trim(
                        ($item->nombres ?? '') . ' ' .
                        ($item->primer_apellido ?? '') . ' ' .
                        ($item->segundo_apellido ?? '')
                    ),
                    'ente'       => $item->institucion->nombre ?? 'N/A',
                    'falta'      => $item->falta_cometida ?? 'N/A',
                    'sancion'    => $item->sanciones->pluck('nombre')->implode(', ') ?: 'N/A',
                    'tipo'       => 'Persona servidora Pública',
                    'periodo'    => $item->acuse->periodo->nombre ?? 'N/A'
                ];
            });

            $sancionados = $sancionados->merge($sp);
        }

        // 4. CONSULTAR PERSONAS FÍSICAS
        if (!$filtroTipo || $filtroTipo == 'Persona Física') {
            $queryPF = PersonasFisica::with(['institucion', 'sanciones', 'acuse.periodo']);
            
            $this->aplicarFiltrosQuery($queryPF, $filtroEnte, $filtroPeriodo);

            $pf = $queryPF->get()->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'expediente' => $item->expediente ?? 'S/N',
                    'nombre'     => trim(
                        ($item->nombres ?? '') . ' ' .
                        ($item->primer_apellido ?? '') . ' ' .
                        ($item->segundo_apellido ?? '')
                    ),
                    'ente'       => $item->institucion->nombre ?? 'N/A',
                    'falta'      => $item->falta_cometida ?? 'N/A',
                    'sancion'    => $item->sanciones->pluck('nombre')->implode(', ') ?: 'N/A',
                    'tipo'       => 'Persona Física',
                    'periodo'    => $item->acuse->periodo->nombre ?? 'N/A'
                ];
            });

            $sancionados = $sancionados->merge($pf);
        }

        // 5. CONSULTAR PERSONAS MORALES
        if (!$filtroTipo || $filtroTipo == 'Persona Moral') {
            $queryPM = PersonasMoral::with(['institucion', 'sanciones', 'acuse.periodo']);
            
            $this->aplicarFiltrosQuery($queryPM, $filtroEnte, $filtroPeriodo);

            $pm = $queryPM->get()->map(function ($item) {
                return [
                    'id'         => $item->id,
                    'expediente' => $item->expediente ?? 'S/N',
                    'nombre'     => $item->nombre_razon_social ?? 'N/A', // Para personas morales usamos razón social
                    'ente'       => $item->institucion->nombre ?? 'N/A',
                    'falta'      => $item->falta_cometida ?? 'N/A',
                    'sancion'    => $item->sanciones->pluck('nombre')->implode(', ') ?: 'N/A',
                    'tipo'       => 'Persona Moral',
                    'periodo'    => $item->acuse->periodo->nombre ?? 'N/A'
                ];
            });

            $sancionados = $sancionados->merge($pm);
        }

        // 6. ENVIAR A LA VISTA
        return view('admin.sancionados.index', [
            'periodos'    => $periodos,
            'entes'       => $entes,
            'tipos'       => $tipos,
            'sancionados' => $sancionados
        ]);
    }

    /**
     * Aplicar filtros de Ente y Periodo a las consultas.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|null  $filtroEnte
     * @param  string|null  $filtroPeriodo
     * @return void
     */
    private function aplicarFiltrosQuery($query, $filtroEnte, $filtroPeriodo)
    {
        if ($filtroEnte) {
            $query->whereHas('institucion', function ($q) use ($filtroEnte) {
                $q->where('nombre', $filtroEnte);
            });
        }

        if ($filtroPeriodo) {
            $query->whereHas('acuse.periodo', function ($q) use ($filtroPeriodo) {
                $q->where('descripcion', $filtroPeriodo);
            });
        }
    }
}