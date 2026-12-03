<!DOCTYPE html>
{{-- Creado por Arturo Rangel --}} 

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Expediente {{ $datosExpediente['numero'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; }
        .header { text-align: center; margin-bottom: 25px; }
        .header h2 { margin: 0; padding-bottom: 5px; color: #2c3e50; }
        .header p { margin: 0; font-size: 14px; }
        
        .section-title { 
            background-color: #f4f4f4; 
            padding: 8px; 
            font-weight: bold; 
            margin-top: 20px; 
            margin-bottom: 10px; 
            border-left: 4px solid #2c3e50;
            text-transform: uppercase;
            font-size: 12px;
        }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; vertical-align: middle; }
        th { background-color: #fafafa; width: 35%; color: #555; }
        
        ul { margin: 0; padding-left: 20px; }
        li { padding: 3px 0; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Expediente de Sanción</h2>
        <p><strong>N° {{ $datosExpediente['numero'] }}</strong></p>
    </div>

    <div class="section-title">Datos Generales del Sancionado</div>
    <table>
        <tr><th>Tipo de Persona</th><td>{{ $datosExpediente['tipo'] }}</td></tr>
        <tr><th>Nombre / Razón Social</th><td>{{ $datosExpediente['nombre'] }}</td></tr>
        
        {{-- CAMPO EXCLUSIVO PARA PERSONA MORAL  --}}
        @if($datosExpediente['tipo'] === 'Persona Moral')
            <tr><th>Objeto Social</th><td>{{ $datosExpediente['objeto_social'] }}</td></tr>
        @endif

        <tr><th>RFC</th><td>{{ $datosExpediente['rfc'] }}</td></tr>
        
        {{-- CAMPOS EXCLUSIVOS PARA FÍSICAS Y SERVIDORES PÚBLICOS --}}
        @if($datosExpediente['tipo'] !== 'Persona Moral')
            <tr><th>CURP</th><td>{{ $datosExpediente['curp'] }}</td></tr>
            <tr><th>Sexo</th><td>{{ $datosExpediente['sexo'] }}</td></tr>
        @endif
        
        <tr><th>Institución</th><td>{{ $datosExpediente['institucion'] }}</td></tr>
    </table>

    {{-- SECCIÓN EXCLUSIVA PARA PERSONA MORAL --}}
    @if($datosExpediente['tipo'] === 'Persona Moral')
        <div class="section-title">Datos del Representante Legal</div>
        <table>
            <tr><th>Nombre del Representante</th><td>{{ $datosExpediente['rep_nombre'] ?: 'N/A' }}</td></tr>
            <tr><th>RFC del Representante</th><td>{{ $datosExpediente['rep_rfc'] }}</td></tr>
            <tr><th>CURP del Representante</th><td>{{ $datosExpediente['rep_curp'] }}</td></tr>
        </table>
    @endif

    <div class="section-title">Detalles de la Falta</div>
    <table>
        <tr><th>Falta Cometida</th><td>{{ $datosExpediente['falta_cometida'] }}</td></tr>
        <tr><th>Normatividad</th><td>{{ $datosExpediente['normatividad'] }}</td></tr>
        <tr><th>Artículo y Fracción</th><td>Art. {{ $datosExpediente['articulo'] }} - Fracc. {{ $datosExpediente['fraccion'] }}</td></tr>
        <tr><th>Tipo / Gravedad de Falta</th><td>{{ $datosExpediente['falta'] }}</td></tr>
    </table>

    <div class="section-title">Resolución e Inhabilitación</div>
    <table>
        <tr><th>Fecha de Resolución</th><td>{{ $datosExpediente['fecha_resolucion'] }}</td></tr>
        <tr><th>Fecha de Notificación</th><td>{{ $datosExpediente['fecha_notificacion'] }}</td></tr>
        <tr><th>Inicio de Inhabilitación</th><td>{{ $datosExpediente['fecha_inicio_inhab'] }}</td></tr>
        <tr><th>Fin de Inhabilitación</th><td>{{ $datosExpediente['fecha_fin_inhab'] }}</td></tr>
    </table>

    <div class="section-title">Sanciones Impuestas</div>
    <table>
        <tr>
            <td style="padding: 10px;">
                @if(count($datosExpediente['sanciones']) > 0)
                    <ul>
                        @foreach($datosExpediente['sanciones'] as $sancion)
                            <li>{{ $sancion }}</li>
                        @endforeach
                    </ul>
                @else
                    <p style="margin: 0; color: #777;">Ninguna sanción registrada.</p>
                @endif
            </td>
        </tr>
    </table>

</body>
</html>