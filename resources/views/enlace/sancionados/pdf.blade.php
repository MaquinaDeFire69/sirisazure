<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte_Expediente_{{ $sancionado->expediente }}</title>
    <style>
        @page {
            size: letter;
            margin: 1.5cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 11pt;
            line-height: 1.4;
            margin: 0;
            padding: 0;
        }
        /* Encabezado Institucional */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border-bottom: 3px solid #6c1d45; /* Guinda Institucional */
            padding-bottom: 10px;
        }
        .header-logo {
            width: 30%;
            font-weight: bold;
            font-size: 16pt;
            color: #6c1d45;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header-title {
            width: 70%;
            text-align: right;
            font-size: 9pt;
            color: #666;
        }
        .header-title h2 {
            margin: 0 0 5px 0;
            font-size: 12pt;
            color: #222;
        }

        /* Título del Documento */
        .doc-title {
            text-align: center;
            background-color: #f5f5f5;
            padding: 10px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .doc-title h1 {
            margin: 0;
            font-size: 14pt;
            color: #111;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            margin: 3px 0 0 0;
            font-size: 9pt;
            color: #666;
        }

        /* Secciones/Bloques de Información */
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            color: #fff;
            background-color: #6c1d45;
            padding: 6px 10px;
            margin-top: 20px;
            margin-bottom: 0;
            text-transform: uppercase;
            border-radius: 3px 3px 0 0;
        }

        /* Tablas de Datos Ficha */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th, .data-table td {
            padding: 10px;
            border: 1px solid #dfdfdf;
            text-align: left;
            vertical-align: top;
        }
        .data-table th {
            background-color: #f9f9f9;
            color: #555;
            font-size: 9pt;
            font-weight: bold;
            width: 30%;
            text-transform: uppercase;
        }
        .data-table td {
            font-size: 10.5pt;
        }

        /* Tabla de Fechas Horizontales */
        .grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .grid-table th, .grid-table td {
            border: 1px solid #dfdfdf;
            padding: 8px;
            text-align: center;
        }
        .grid-table th {
            background-color: #f9f9f9;
            font-size: 8.5pt;
            color: #555;
            font-weight: bold;
        }

        /* Destacados */
        .badge-danger {
            background-color: #ebccd1;
            color: #a94442;
            padding: 4px 8px;
            font-weight: bold;
            border-radius: 3px;
            border: 1px solid #ebccd1;
            display: inline-block;
        }
        
        /* Pie de página con firmas de validez legal */
        .footer-signature {
            margin-top: 50px;
            width: 100%;
            text-align: center;
        }
        .signature-line {
            width: 250px;
            border-bottom: 1px solid #333;
            margin: 0 auto 5px auto;
        }
        .footer-note {
            margin-top: 30px;
            font-size: 7.5pt;
            color: #999;
            text-align: justify;
            line-height: 1.2;
            border-top: 1px dashed #ccc;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td class="header-logo">
                S I R I S
            </td>
            <td class="header-title">
                <h2>SISTEMA DE REGISTRO DE INHABILITADOS Y SANCIONADOS</h2>
                SECRETARÍA ANTICORRUPCIÓN Y BUEN GOBIERNO | PLATAFORMA DIGITAL
            </td>
        </tr>
    </table>

    <div class="doc-title">
        <h1>CONSTANCIA DE EXPEDIENTE DE SANCIÓN</h1>
        <p>Documento de Control Interno generado el: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="section-title">Información de Identificación del Expediente</div>
    <table class="data-table">
        <tr>
            <th>Número de Expediente</th>
            <td style="font-weight: bold; color: #6c1d45;">{{ $sancionado->expediente ?? 'S/N' }}</td>
        </tr>
        <tr>
            <th>ID de Referencia S3</th>
            <td style="font-family: monospace; font-size: 10pt;">{{ $sancionado->referencia_s3 }}</td>
        </tr>
        <tr>
            <th>Ejercicio Fiscal</th>
            <td>{{ $sancionado->ejercicio }}</td>
        </tr>
    </table>

    <div class="section-title">Datos Generales del Sancionado ({{ $sancionado->tipo_label }})</div>
    <table class="data-table">
        <tr>
            <th>Nombre o Razón Social</th>
            <td style="font-weight: bold; font-size: 11pt;">{{ $sancionado->nombre_completo }}</td>
        </tr>
        <tr>
            <th>Ente Público de Adscripción / Origen</th>
            <td>{{ $sancionado->ente_publico }}</td>
        </tr>
        <tr>
            <th>Identificadores Oficiales</th>
            <td>
                <strong>RFC:</strong> {{ $sancionado->identificador_fiscal }} 
                @if($sancionado->tipo_sujeto !== 'persona_moral')
                    &nbsp;|&nbsp; <strong>CURP:</strong> {{ $sancionado->curp_datos }}
                @endif
            </td>
        </tr>
    </table>

    <div class="section-title">Detalles de la Falta y Resolución Jurídica</div>
    <table class="data-table">
        <tr>
            <th>Conducta o Falta Cometida</th>
            <td>
                <span class="badge-danger">{{ $sancionado->falta }}</span>
            </td>
        </tr>
        <tr>
            <th>Tipo de Medida Correctiva</th>
            <td style="font-weight: bold;">{{ $sancionado->tipo_sancion }}</td>
        </tr>
        <tr>
            <th>Sustento Normativo</th>
            <td>
                <span style="font-size: 9.5pt; color: #555; display: block; margin-bottom: 4px;">{{ $sancionado->norma }}</span>
                <strong>{{ $sancionado->articulo_txt }}</strong>
            </td>
        </tr>
    </table>

    <div class="section-title">Cronología Procesal de la Sanción</div>
    <table class="grid-table">
        <thead>
            <tr>
                <th>Fecha de Resolución</th>
                <th>Fecha de Notificación</th>
                <th>Fecha Resolución Firme</th>
                <th>Fecha Notificación Firme</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $sancionado->f_resolucion }}</td>
                <td>{{ $sancionado->f_notificacion }}</td>
                <td style="font-weight: bold; color: green;">{{ $sancionado->f_firme }}</td>
                <td>
                    {{ $sancionado->fecha_notificacion_firme ? date('d/m/Y', strtotime($sancionado->fecha_notificacion_firme)) : 'No registrada' }}
                </td>
            </tr>
        </tbody>
    </table>

    <div class="footer-signature">
        <br><br><br>
        <div class="signature-line"></div>
        <p style="margin:0; font-size: 9pt; font-weight: bold; color: #444;">DIRECCIÓN GENERAL DE RESPONSABILIDADES ADMINISTRATIVAS</p>
        <p style="margin:0; font-size: 8pt; color: #666;">Sistema SIRIS - Constancia Oficial Automatizada</p>
    </div>

    <div class="footer-note">
        <strong>NOTA DE CONFIDENCIALIDAD Y LEGALIDAD:</strong> La información contenida en esta constancia documental proviene directamente de los registros validados del Sistema de Control de Enlaces (SIRIS) en sincronía con los datos de la plataforma S3. Este reporte se expide exclusivamente para efectos informativos, de supervisión técnica y transparencia institucional de la administración pública vigente para el ejercicio fiscal 2026. Cualquier alteración a este documento invalida su legitimidad ante los órganos internos de control correspondientes.
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>