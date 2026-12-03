<?php

namespace App\Http\Controllers\Enlace\Sancionados;

use App\Http\Controllers\Controller;
use App\Models\Acuse;
use App\Models\ServidoresPublico; // O tu modelo correspondiente
use App\Models\PersonasFisica;
use App\Models\PersonasMoral;
use Barryvdh\DomPDF\Facade\Pdf;

class SancionadosReporteController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $institucionId = $user->institucion_id;

        $acuses = Acuse::with([
            'institucion',
            'periodo',
            'servidorespublicos',
            'personasfisicas',
            'personasmorales'
        ])
        ->where('institucion_id', $institucionId)
        ->orderBy('id', 'desc')
        ->get();

        $sancionados = collect();

        $meses = [
            1 => 'ENERO', 2 => 'FEBRERO', 3 => 'MARZO', 4 => 'ABRIL',
            5 => 'MAYO', 6 => 'JUNIO', 7 => 'JULIO', 8 => 'AGOSTO',
            9 => 'SEPTIEMBRE', 10 => 'OCTUBRE', 11 => 'NOVIEMBRE', 12 => 'DICIEMBRE'
        ];

        foreach ($acuses as $acuse) {
            // Intentamos obtener año y mes desde la relación del periodo
            if ($acuse->periodo) {
                $anioFila = $acuse->periodo->ejercicio ?? $acuse->periodo->anio ?? ($acuse->created_at ? $acuse->created_at->format('Y') : '');
                
                // Si el periodo tiene campo de mes (ej. 1, 2... 12) o si hay que analizar la fecha
                $numMes   = $acuse->periodo->mes ?? ($acuse->created_at ? $acuse->created_at->month : null);
                $mesFila  = $numMes ? ($meses[(int)$numMes] ?? '') : '';
            } else {
                $fechaRaw = $acuse->fecha_reporte_acuse ?? $acuse->created_at;
                $fecha    = $fechaRaw ? \Carbon\Carbon::parse($fechaRaw) : null;
                $anioFila = $fecha ? $fecha->format('Y') : '';
                $mesFila  = $fecha ? ($meses[$fecha->month] ?? '') : '';
            }

            // Servidores Públicos
            if ($acuse->servidorespublicos && $acuse->servidorespublicos->isNotEmpty()) {
                foreach ($acuse->servidorespublicos as $sp) {
                    $sancionados->push((object)[
                        'id'              => $sp->id,
                        'expediente'      => $sp->expediente ?? $acuse->validacion_acuse ?? 'S/N',
                        'nombre_completo' => mb_strtoupper(trim("{$sp->nombre} {$sp->primer_apellido} {$sp->segundo_apellido}")),
                        'ente_publico'    => $acuse->institucion->nombre ?? 'N/A',
                        'falta'           => $sp->falta_cometida ?? $sp->falta ?? 'NO GRAVE',
                        'tipo_sancion'    => $sp->tipo_sancion ?? 'SANCIONADO',
                        'tipo_label'      => 'SERVIDOR PÚBLICO',
                        'tipo_sujeto'     => 'servidor_publico',
                        'ejercicio_fila'  => $anioFila,
                        'mes_fila'        => $mesFila,
                    ]);
                }
            }

            // Personas Físicas
            if ($acuse->personasfisicas && $acuse->personasfisicas->isNotEmpty()) {
                foreach ($acuse->personasfisicas as $pf) {
                    $sancionados->push((object)[
                        'id'              => $pf->id,
                        'expediente'      => $pf->expediente ?? $acuse->validacion_acuse ?? 'S/N',
                        'nombre_completo' => mb_strtoupper(trim("{$pf->nombre} {$pf->primer_apellido} {$pf->segundo_apellido}")),
                        'ente_publico'    => $acuse->institucion->nombre ?? 'N/A',
                        'falta'           => $pf->falta_cometida ?? $pf->falta ?? 'GRAVE',
                        'tipo_sancion'    => $pf->tipo_sancion ?? 'SANCIONADO',
                        'tipo_label'      => 'PERSONA FÍSICA',
                        'tipo_sujeto'     => 'persona_fisica',
                        'ejercicio_fila'  => $anioFila,
                        'mes_fila'        => $mesFila,
                    ]);
                }
            }

            // Personas Morales
            if ($acuse->personasmorales && $acuse->personasmorales->isNotEmpty()) {
                foreach ($acuse->personasmorales as $pm) {
                    $sancionados->push((object)[
                        'id'              => $pm->id,
                        'expediente'      => $pm->expediente ?? $acuse->validacion_acuse ?? 'S/N',
                        'nombre_completo' => mb_strtoupper($pm->nombre_razon_social ?? $pm->razon_social ?? ''),
                        'ente_publico'    => $acuse->institucion->nombre ?? 'N/A',
                        'falta'           => $pm->falta_cometida ?? $pm->falta ?? 'GRAVE',
                        'tipo_sancion'    => $pm->tipo_sancion ?? 'SANCIONADO',
                        'tipo_label'      => 'PERSONA MORAL',
                        'tipo_sujeto'     => 'persona_moral',
                        'ejercicio_fila'  => $anioFila,
                        'mes_fila'        => $mesFila,
                    ]);
                }
            }
}

        return view('enlace.sancionados.index', compact('sancionados'));
    }

    /**
     * Muestra la vista detallada dentro del Dashboard (show.blade.php)
     */
    public function show($tipo, $id)
    {
        if ($tipo === 'acuse') {
            $acuse = Acuse::with(['institucion', 'periodo'])->findOrFail($id);

            // Mapeamos a un objeto uniforme para que encaje dentro de show.blade.php
            $sancionado = (object)[
                'expediente'           => $acuse->validacion_acuse ?? ('ACUSE-S3-'.$acuse->id),
                'tipo_label'           => 'ACUSE GENERADO',
                'tipo_sujeto'          => 'acuse',
                'nombre_completo'      => 'INFORME QUINCENAL EN CEROS (' . ($acuse->periodo->nombre ?? 'PERIODO ESPECIAL') . ')',
                'identificador_fiscal' => 'N/A',
                'curp_datos'           => 'N/A',
                'ente_publico'         => $acuse->institucion->nombre ?? 'N/A',
                'puesto'               => 'N/A',
                'tipo_sancion'         => 'INFORME EN CEROS',
                'falta'                => 'SIN SANCIÓN',
                'articulo_txt'         => 'Bases para el Funcionamiento del SLI S3',
                'f_resolucion'         => $acuse->created_at ? $acuse->created_at->format('d/m/Y') : 'N/A',
                'f_notificacion'       => 'N/A',
                'f_firme'              => 'SI',
                'referencia_s3'        => $acuse->validacion_acuse ?? 'N/A'
            ];

            return view('enlace.sancionados.show', compact('sancionado'));
        }

        $sancionado = $this->obtenerSancionado($tipo, $id);
        return view('enlace.sancionados.show', compact('sancionado'));
    }

    /**
     * Atiende la ruta: /enlace/sancionados/expediente/pdf/{tipo}/{id}
     */
    /**
     * Atiende la ruta: /enlace/sancionados/expediente/pdf/{tipo}/{id}
     */
    public function exportarPdf($tipo, $id)
    {
        if ($tipo === 'acuse') {
            return $this->exportarAcusePdf($id);
        }

        $sancionado = $this->obtenerSancionado($tipo, $id);
        
        // Sanitizar el expediente eliminando '/' y '\' para evitar el error de cabeceras HTTP
        $expedienteLimpio = str_replace(['/', '\\'], '-', $sancionado->expediente ?? 'SN');

        $pdf = Pdf::loadView('enlace.sancionados.pdf_expediente', compact('sancionado'))
            ->setPaper('letter', 'portrait');

        return $pdf->stream("Expediente_{$expedienteLimpio}.pdf");
    }

    /**
     * Atiende la ruta: /enlace/sancionados/acuse/pdf/{id}
     */
    public function exportarAcusePdf($id)
    {
        $acuse = Acuse::with(['institucion', 'periodo'])->findOrFail($id);
        
        $folioLimpio = str_replace(['/', '\\'], '-', $acuse->validacion_acuse ?? $acuse->id);

        $pdf = Pdf::loadView('enlace.sancionados.pdf_acuse', compact('acuse'))
        ->setOption(['isRemoteEnabled' => true])    
        ->setPaper('letter', 'portrait');

        return $pdf->stream("Acuse_Informe_Quincenal_{$folioLimpio}.pdf");
    }

    private function obtenerSancionado($tipo, $id)
    {
        if ($tipo === 'servidor_publico') {
            $model = ServidoresPublico::with('acuse.institucion')->findOrFail($id);
            $tipoLabel = 'SERVIDOR PÚBLICO';
        } elseif ($tipo === 'persona_fisica') {
            $model = PersonasFisica::with('acuse.institucion')->findOrFail($id);
            $tipoLabel = 'PERSONA FÍSICA';
        } else {
            $model = PersonasMoral::with('acuse.institucion')->findOrFail($id);
            $tipoLabel = 'PERSONA MORAL';
        }

        return (object)[
            'expediente'           => $model->expediente ?? 'S/N',
            'tipo_label'           => $tipoLabel,
            'tipo_sujeto'          => $tipo,
            'nombre_completo'      => mb_strtoupper(trim(($model->nombre ?? '') . ' ' . ($model->primer_apellido ?? '') . ' ' . ($model->segundo_apellido ?? '')) ?: ($model->razon_social ?? 'N/A')),
            'identificador_fiscal' => $model->rfc ?? $model->identificador_fiscal ?? 'N/A',
            'curp_datos'           => $model->curp ?? 'N/A',
            'ente_publico'         => $model->acuse->institucion->nombre ?? 'N/A',
            'puesto'               => $model->puesto_cargo ?? $model->puesto ?? 'N/A',
            'tipo_sancion'         => $model->tipo_sancion ?? 'SANCIONADO',
            'falta'                => $model->falta_cometida ?? $model->falta ?? 'N/A',
            'articulo_txt'         => $model->sustento_legal ?? $model->articulo_txt ?? 'N/A',
            'f_resolucion'         => $model->fecha_resolucion ?? 'N/A',
            'f_notificacion'       => $model->fecha_notificacion ?? 'N/A',
            'f_firme'              => $model->resolucion_firme ?? 'N/A',
            'referencia_s3'        => $model->referencia_s3 ?? $model->acuse->validacion_acuse ?? 'N/A'
        ];
    }
}