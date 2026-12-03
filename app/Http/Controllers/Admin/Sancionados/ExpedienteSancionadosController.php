<?php
//Creado por Arturo Rangel
namespace App\Http\Controllers\Admin\Sancionados;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\ServidoresPublico;
use App\Models\PersonasFisica;
use App\Models\PersonasMoral;

class ExpedienteSancionadosController extends Controller
{
    public function mostrar($tipo, $id)
    {
        $datosExpediente = $this->obtenerDatosExpediente($tipo, $id);
        
        if (!$datosExpediente) {
            abort(404, 'Expediente no encontrado');
        }

        return view('admin.sancionados.expediente', compact('datosExpediente', 'id', 'tipo'));
    }

    

    public function exportarPdf($tipo, $id)
    {
        $datosExpediente = $this->obtenerDatosExpediente($tipo, $id);

        if (!$datosExpediente) {
            abort(404, 'Expediente no encontrado');
        }

        $pdf = Pdf::loadView('admin.sancionados.pdf_export', compact('datosExpediente'));
        
        // LIMPIEZA DEL NOMBRE DEL ARCHIVO : 
        // Cambiamos las diagonales '/' o '\' por guiones '-' para evitar el error de Symfony
        $numeroLimpio = str_replace(['/', '\\'], '-', $datosExpediente['numero']);
        $nombreArchivo = 'Expediente_' . $numeroLimpio . '.pdf';
        
        return $pdf->stream($nombreArchivo);
    }

    /**
     * Función unificada para consultar cualquiera de las 3 tablas
     */
    private function obtenerDatosExpediente($tipo, $id)
    {
        $expediente = null;

        if ($tipo === 'Persona servidora Pública') {
            $expediente = ServidoresPublico::with(['institucion', 'sanciones'])->find($id);
        } elseif ($tipo === 'Persona Física') {
            $expediente = PersonasFisica::with(['institucion', 'sanciones'])->find($id);
        } elseif ($tipo === 'Persona Moral') {
            $expediente = PersonasMoral::with(['institucion', 'sanciones'])->find($id);
        }

        if (!$expediente) return null;

        // Mapear los datos al formato que espera la vista
        return [
            'tipo' => $tipo, // Añadido para controlar la vista del PDF fácilmente
            'numero' => $expediente->expediente ?? 'S/N',
            
            'nombre' => $tipo === 'Persona Moral' 
                ? ($expediente->nombre_razon_social ?? 'N/A') 
                : trim(($expediente->nombre ?? '') . ' ' . ($expediente->primer_apellido ?? '') . ' ' . ($expediente->segundo_apellido ?? '')),
            
            'curp' => $expediente->curp ?? 'N/A',

            'rfc' => $tipo === 'Persona Moral' 
                ? ($expediente->rfc_razon_social ?? 'N/A') 
                : ($expediente->rfc ?? 'N/A'),

            'objeto_social' => $tipo === 'Persona Moral' ? ($expediente->objeto_social ?? 'N/A') : null,

            'sexo' => $expediente->sexo ?? 'N/A',
            'institucion' => $expediente->institucion->nombre ?? 'N/A',
            'falta_cometida' => $expediente->falta_cometida ?? 'N/A', 
            'normatividad' => $expediente->nombre_normatividad ?? 'N/A',
            'articulo' => $expediente->articulo ?? 'N/A',
            'fraccion' => $expediente->fraccion ?? 'N/A',
            'falta' => $expediente->tipo_falta ?? 'N/A', 
            'fecha_resolucion' => $expediente->fecha_resolucion ?? 'N/A',
            'fecha_notificacion' => $expediente->fecha_notificacion ?? 'N/A',
            'fecha_inicio_inhab' => $expediente->inhabilitacion_inicio ?? 'N/A',
            'fecha_fin_inhab' => $expediente->inhabilitacion_final ?? 'N/A',
            'sanciones' => $expediente->sanciones->pluck('nombre')->toArray(),

            // --- DATOS DEL REPRESENTANTE LEGAL (Solo aplica para Personas Morales) ---
            // Nota: Verifica que estas columnas coincidan con las de tu base de datos para el representante.
            'rep_nombre' => $tipo === 'Persona Moral' 
                ? trim(($expediente->nombre_representante ?? '') . ' ' . ($expediente->primer_apellido_representante ?? '') . ' ' . ($expediente->segundo_apellido_representante ?? '')) 
                : null,
            'rep_rfc' => $tipo === 'Persona Moral' ? ($expediente->rfc_repesentante ?? 'N/A') : null,
            'rep_curp' => $tipo === 'Persona Moral' ? ($expediente->curp_representante ?? 'N/A') : null,
        ];
    }
}