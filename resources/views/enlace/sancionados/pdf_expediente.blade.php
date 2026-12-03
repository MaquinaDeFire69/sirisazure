<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente_{{ $sancionado->expediente }}</title>
    <style>
        @page { 
            size: letter; 
            margin: 1.2cm; 
        }
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            color: #222; 
            font-size: 10pt; 
            line-height: 1.4; 
        }
        .header-table { 
            width: 100%; 
            border-collapse: collapse; 
            border-bottom: 3px solid #1a365d; 
            padding-bottom: 8px; 
            margin-bottom: 15px; 
        }
        .header-logo { 
            font-size: 16pt; 
            font-weight: bold; 
            color: #1a365d; 
        }
        .header-title { 
            text-align: right; 
            font-size: 8.5pt; 
            color: #555; 
        }
        .doc-title { 
            text-align: center; 
            background-color: #f4f4f4; 
            padding: 8px; 
            border: 1px solid #ddd; 
            margin-bottom: 15px; 
            font-weight: bold; 
            font-size: 11pt; 
            color: #1a365d; 
        }
        .data-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 15px; 
        }
        .data-table th, .data-table td { 
            border: 1px solid #ccc; 
            padding: 6px 8px; 
            font-size: 9pt; 
        }
        /* Estilo para las etiquetas de la izquierda */
        .data-table th.label-cell { 
            background-color: #f8fafc; 
            text-align: left; 
            width: 35%; 
            color: #334155;
            font-weight: bold;
        }
        /* Estilo para los encabezados de sección */
        .data-table th.section-header {
            background-color: #1a365d; 
            color: #ffffff !important; 
            text-align: left;
            font-weight: bold;
            font-size: 9.5pt;
            letter-spacing: 0.5px;
            padding: 7px 10px;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-logo">S E S A E Q R O O</td>
            <td class="header-title">
                <strong>SISTEMA LOCAL DE INFORMACIÓN DE SANCIONADOS</strong><br>
                FICHA TÉCNICA DE EXPEDIENTE INDIVIDUAL
            </td>
        </tr>
    </table>

    <div class="doc-title">
        EXPEDIENTE: {{ $sancionado->expediente }} ({{ $sancionado->tipo_label }})
    </div>

    <table class="data-table">
        <tr>
            <th colspan="2" class="section-header">1. IDENTIFICACIÓN DEL SANCIONADO</th>
        </tr>
        <tr>
            <th class="label-cell">Nombre o Razón Social:</th>
            <td><strong>{{ $sancionado->nombre_completo }}</strong></td>
        </tr>
        <tr>
            <th class="label-cell">RFC (Identificador Fiscal):</th>
            <td>{{ $sancionado->identificador_fiscal }}</td>
        </tr>
        @if(($sancionado->tipo_sujeto ?? '') !== 'persona_moral')
        <tr>
            <th class="label-cell">CURP:</th>
            <td>{{ $sancionado->curp_datos }}</td>
        </tr>
        @endif

        <tr>
            <th colspan="2" class="section-header">2. ORIGEN Y ADSCRIPCIÓN</th>
        </tr>
        <tr>
            <th class="label-cell">Dependencia u Organismo (Ente):</th>
            <td>{{ $sancionado->ente_publico }}</td>
        </tr>
        <tr>
            <th class="label-cell">Puesto, Cargo o Comisión:</th>
            <td>{{ $sancionado->puesto }}</td>
        </tr>

        <tr>
            <th colspan="2" class="section-header">3. DETALLES DE LA SANCIÓN</th>
        </tr>
        <tr>
            <th class="label-cell">Tipo de Medida Correctiva:</th>
            <td><strong style="color: #c53030;">{{ $sancionado->tipo_sancion }}</strong></td>
        </tr>
        <tr>
            <th class="label-cell">Falta o Conducta Cometida:</th>
            <td>{{ $sancionado->falta }}</td>
        </tr>
        <tr>
            <th class="label-cell">Sustento Jurídico:</th>
            <td>{{ $sancionado->articulo_txt }}</td>
        </tr>

        <tr>
            <th colspan="2" class="section-header">4. CRONOLOGÍA PROCESAL</th>
        </tr>
        <tr>
            <th class="label-cell">Fecha de Resolución:</th>
            <td>{{ $sancionado->f_resolucion }}</td>
        </tr>
        <tr>
            <th class="label-cell">Fecha de Notificación:</th>
            <td>{{ $sancionado->f_notificacion }}</td>
        </tr>
        <tr>
            <th class="label-cell">Resolución Firme:</th>
            <td>{{ $sancionado->f_firme }}</td>
        </tr>
        <tr>
            <th class="label-cell">Sello / Folio Único S3:</th>
            <td><code>{{ $sancionado->referencia_s3 }}</code></td>
        </tr>
    </table>

</body>
</html>