<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Asistencia</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 12px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 15px; padding: 0 10px; }
        .meta span { color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #8b5cf6; color: white; padding: 10px 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .text-center { text-align: center; }
        .status { padding: 3px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .status-completo { background: #dcfce7; color: #166534; }
        .status-incompleto { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 9px; }
        .summary { background: #f1f5f9; padding: 15px; margin-top: 15px; border-radius: 5px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>⏰ Reporte de Asistencia</h1>
        <p>Sistema Integral de Gestión de Recursos Humanos (SIGRH)</p>
    </div>
    
    <div class="meta">
        <span>Fecha de generación: {{ now()->format('d/m/Y H:i') }}</span>
        <span>Período: {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}</span>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Empleado</th>
                <th>Cédula</th>
                <th>Departamento</th>
                <th class="text-center">Fecha</th>
                <th class="text-center">Entrada</th>
                <th class="text-center">Salida</th>
                <th class="text-center">Horas</th>
                <th class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($asistencias as $index => $asistencia)
            @php
                $horasTrabajadas = 0;
                if ($asistencia->hora_entrada && $asistencia->hora_salida) {
                    $entrada = \Carbon\Carbon::parse($asistencia->hora_entrada);
                    $salida = \Carbon\Carbon::parse($asistencia->hora_salida);
                    $horasTrabajadas = $entrada->diffInHours($salida);
                }
                $completo = $asistencia->hora_entrada && $asistencia->hora_salida;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $asistencia->empleado->nombre_completo ?? 'N/A' }}</strong></td>
                <td>{{ $asistencia->empleado->cedula ?? 'N/A' }}</td>
                <td>{{ $asistencia->empleado->departamentoArea->nombre ?? 'N/A' }}</td>
                <td class="text-center">{{ $asistencia->fecha ? $asistencia->fecha->format('d/m/Y') : 'N/A' }}</td>
                <td class="text-center">{{ $asistencia->hora_entrada ? \Carbon\Carbon::parse($asistencia->hora_entrada)->format('H:i') : '-' }}</td>
                <td class="text-center">{{ $asistencia->hora_salida ? \Carbon\Carbon::parse($asistencia->hora_salida)->format('H:i') : '-' }}</td>
                <td class="text-center">{{ $horasTrabajadas }} hrs</td>
                <td class="text-center">
                    <span class="status status-{{ $completo ? 'completo' : 'incompleto' }}">
                        {{ $completo ? 'Completo' : 'Incompleto' }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="summary">
        <strong>Resumen:</strong> 
        Total Registros: {{ $asistencias->count() }} | 
        Completos: {{ $asistencias->filter(fn($a) => $a->hora_entrada && $a->hora_salida)->count() }} | 
        Incompletos: {{ $asistencias->filter(fn($a) => !$a->hora_entrada || !$a->hora_salida)->count() }}
    </div>
    
    <div class="footer">
        <p>SIGRH - Sistema de Recursos Humanos | Documento generado automáticamente</p>
    </div>
</body>
</html>
