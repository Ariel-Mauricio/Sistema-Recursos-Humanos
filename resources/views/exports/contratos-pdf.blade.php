<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Contratos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 12px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 15px; padding: 0 10px; }
        .meta span { color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f59e0b; color: white; padding: 10px 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .status { padding: 3px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .status-vigente { background: #dcfce7; color: #166534; }
        .status-vencido { background: #fee2e2; color: #991b1b; }
        .status-porvencer { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 9px; }
        .summary { background: #f1f5f9; padding: 15px; margin-top: 15px; border-radius: 5px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📄 Reporte de Contratos</h1>
        <p>Sistema Integral de Gestión de Recursos Humanos (SIGRH)</p>
    </div>
    
    <div class="meta">
        <span>Fecha de generación: {{ now()->format('d/m/Y H:i') }}</span>
        <span>Total contratos: {{ $contratos->count() }}</span>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Empleado</th>
                <th>Cédula</th>
                <th>Tipo Contrato</th>
                <th class="text-center">Fecha Inicio</th>
                <th class="text-center">Fecha Vencimiento</th>
                <th class="text-right">Salario</th>
                <th class="text-center">Días Rest.</th>
                <th class="text-center">Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contratos as $index => $contrato)
            @php
                $diasRestantes = 0;
                $estado = 'vigente';
                $estadoText = 'Vigente';
                
                if ($contrato->fecha_vencimiento) {
                    $diasRestantes = now()->diffInDays($contrato->fecha_vencimiento, false);
                    if ($diasRestantes < 0) {
                        $estado = 'vencido';
                        $estadoText = 'Vencido';
                    } elseif ($diasRestantes <= 30) {
                        $estado = 'porvencer';
                        $estadoText = 'Por vencer';
                    }
                }
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $contrato->empleado->nombre_completo ?? 'N/A' }}</strong></td>
                <td>{{ $contrato->empleado->cedula ?? 'N/A' }}</td>
                <td>{{ $contrato->tipoContrato->nombre ?? 'N/A' }}</td>
                <td class="text-center">{{ $contrato->fecha_inicio ? $contrato->fecha_inicio->format('d/m/Y') : 'N/A' }}</td>
                <td class="text-center">{{ $contrato->fecha_vencimiento ? $contrato->fecha_vencimiento->format('d/m/Y') : 'Indefinido' }}</td>
                <td class="text-right">${{ number_format($contrato->salario ?? 0, 2) }}</td>
                <td class="text-center">{{ $diasRestantes > 0 ? $diasRestantes : ($diasRestantes < 0 ? abs($diasRestantes) . ' (v)' : '-') }}</td>
                <td class="text-center">
                    <span class="status status-{{ $estado }}">
                        {{ $estadoText }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    @php
        $vigentes = $contratos->filter(function($c) {
            if (!$c->fecha_vencimiento) return true;
            return now()->diffInDays($c->fecha_vencimiento, false) > 30;
        })->count();
        
        $porVencer = $contratos->filter(function($c) {
            if (!$c->fecha_vencimiento) return false;
            $dias = now()->diffInDays($c->fecha_vencimiento, false);
            return $dias >= 0 && $dias <= 30;
        })->count();
        
        $vencidos = $contratos->filter(function($c) {
            if (!$c->fecha_vencimiento) return false;
            return now()->diffInDays($c->fecha_vencimiento, false) < 0;
        })->count();
    @endphp
    
    <div class="summary">
        <strong>Resumen:</strong> 
        Total: {{ $contratos->count() }} | 
        Vigentes: {{ $vigentes }} | 
        Por Vencer (30 días): {{ $porVencer }} | 
        Vencidos: {{ $vencidos }}
    </div>
    
    <div class="footer">
        <p>SIGRH - Sistema de Recursos Humanos | Documento generado automáticamente</p>
    </div>
</body>
</html>
