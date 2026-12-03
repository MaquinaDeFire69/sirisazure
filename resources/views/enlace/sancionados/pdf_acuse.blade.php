<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acuse_Informe_Quincenal_{{ $acuse->id }}</title>
    <style>
        @page { 
            size: letter; 
            margin: 1.2cm; 
        }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            color: #222; 
            font-size: 9pt; 
            line-height: 1.4; 
        }
        .header-table { 
            width: 100%; 
            border-collapse: collapse; 
            border-bottom: 2px solid #1a365d; 
            padding-bottom: 8px; 
            margin-bottom: 12px; 
        }
        .header-logo { 
            font-size: 14pt; 
            font-weight: bold; 
            color: #1a365d; 
        }
        .header-title { 
            text-align: right; 
            font-size: 8pt; 
            color: #555; 
        }
        .doc-title { 
            text-align: center; 
            background-color: #f4f4f4; 
            padding: 6px; 
            border: 1px solid #ccc; 
            margin-bottom: 12px; 
            font-weight: bold; 
            font-size: 10pt; 
            color: #1a365d; 
            text-transform: uppercase;
        }
        .fundamento-box {
            border: 1px solid #1a365d;
            background-color: #f8fafc;
            padding: 8px;
            font-size: 8pt;
            text-align: justify;
            margin-bottom: 15px;
            line-height: 1.3;
        }
        .data-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 15px; 
        }
        .data-table th, .data-table td { 
            border: 1px solid #ccc; 
            padding: 5px 8px; 
            font-size: 8.5pt; 
        }
        .data-table th { 
            background-color: #f0f0f0; 
            text-align: left; 
            width: 30%; 
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .footer-table td {
            vertical-align: middle;
        }
        .cadena-box {
            font-family: monospace;
            font-size: 7pt;
            word-break: break-all;
            background: #f1f5f9;
            padding: 6px;
            border: 1px dashed #cbd5e1;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-logo">S E S A E Q R O O</td>
            <td class="header-title">
                <strong>SECRETARÍA EJECUTIVA DEL SISTEMA ANTICORRUPCIÓN DEL ESTADO DE QUINTANA ROO</strong><br>
                SISTEMA LOCAL DE INFORMACIÓN DE SANCIONADOS (S3)
            </td>
        </tr>
    </table>

    <div class="doc-title">ACUSE DE RECIBIDO</div>

    <!-- Fundamento legal proporcionado -->
    <div class="fundamento-box">
        Con fundamento en los artículos 48 párrafo segundo, 49 fracción III, 50, 52 y 53 de la Ley General del Sistema Nacional Anticorrupción, 27 párrafo cuarto de la Ley General de Responsabilidades Administrativas, 41 de la Ley del Sistema Anticorrupción del Estado de Quintana Roo, 40 fracción II de los Estatutos de la Secretaría Ejecutiva del Sistema Anticorrupción del Estado de Quintana Roo, 6, 7 y 10 de las Bases para el Funcionamiento del Sistema Local de Información del Sistema Anticorrupción del Estado de Quintana, se recibe la información anexada en la presente plataforma referente a los informes quincenales de registro de sanciones emitidas en el periodo correspondiente.
        <br><br>
        <strong>Dirección de Servicios Tecnológicos y Plataforma Digital de la SESAEQROO</strong>
    </div>

    <!-- Datos del Acuse -->
    <table class="data-table">
        <tr>
            <th>Ente Público / Institución:</th>
            <td><strong>{{ $acuse->institucion->nombre ?? 'N/A' }}</strong></td>
        </tr>
        <tr>
            <th>Periodo Reportado:</th>
            <td>
                {{ $acuse->periodo->descripcion ?? 'N/A' }}
            </td>
        </tr>
        <tr>
            <th>Folio Único de Validación:</th>
            <td><code>{{ $acuse->validacion_acuse ?? ('ACUSE-S3-'.$acuse->id) }}</code></td>
        </tr>
        <tr>
            <th>Fecha y Hora de Recepción:</th>
            <td>{{ $acuse->created_at ? $acuse->created_at->format('d/m/Y H:i:s') : date('d/m/Y H:i:s') }}</td>
        </tr>
    </table>

    <!-- QR y Cadena Digital -->
    @php
        $cadenaQr = $acuse->validacion_acuse ?? ('ACUSE-S3-' . $acuse->id);
    @endphp

    <table class="footer-table">
        <tr>
            <td style="width: 75%; padding-right: 15px;">
                <strong>Sello Digital / Cadena de Validación:</strong>
                <div class="cadena-box">
                    ||S3|SESAEQROO|{{ $acuse->institucion_id }}|{{ $cadenaQr }}|{{ $acuse->created_at }}||
                </div>
            </td>
            <td style="width: 25%; text-align: center; vertical-align: middle;">
                @php
                    $textoQr = "||S3|SESAEQROO|" . ($acuse->institucion_id ?? '') . "|" . ($acuse->validacion_acuse ?? '') . "|" . ($acuse->fecha_reporte_acuse ?? $acuse->created_at) . "||";
                    $qrUrl = "https://quickchart.io/qr?text=" . urlencode($textoQr) . "&size=100";
                @endphp
                
                <img src="{{ $qrUrl }}" width="100" height="100" alt="Código QR">
            </td>
        </tr>
    </table>

</body>
</html>