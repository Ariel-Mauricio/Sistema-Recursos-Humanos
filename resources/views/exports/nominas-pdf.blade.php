<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Nómina</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 12px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 15px; padding: 0 10px; }
        .meta span { color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #10b981; color: white; padding: 10px 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .text-right { text-align: right; }
        .status { padding: 3px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .status-pagado { background: #dcfce7; color: #166534; }
        .status-pendiente { background: #fef3c7; color: #92400e; }
        .status-aprobado { background: #dbeafe; color: #1e40af; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 9px; }
        .summary { background: #f1f5f9; padding: 15px; margin-top: 15px; border-radius: 5px; }
        .summary-grid { display: table; width: 100%; }
        .summary-item { display: table-cell; text-align: center; padding: 10px; }
        .summary-item h3 { font-size: 18px; color: #10b981; }
        .summary-item p { font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>💰 Reporte de Nómina</h1>
        <p>Sistema Integral de Gestión de Recursos Humanos (SIGRH)</p>
    </div>
    
    <div class="meta">
        <span>Fecha de generación: {{ now()->format('d/m/Y H:i') }}</span>
        <span>Período: {{ str_pad($mes, 2, '0', STR_PAD_LEFT) }}/{{ $anio }}</span>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Empleado</th>
                <th>Cédula</th>
                <th>Departamento</th>
                <th>Período</th>
                <th class="text-right">Salario Base</th>
                <th class="text-right">Bonificaciones</th>
                <th class="text-right">Deducciones</th>
                <th class="text-right">Salario Neto</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($nominas as $index => $nomina)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><strong>{{ $nomina->empleado->nombre_completo ?? 'N/A' }}</strong></td>
                <td>{{ $nomina->empleado->cedula ?? 'N/A' }}</td>
                <td>{{ $nomina->empleado->departamentoArea->nombre ?? 'N/A' }}</td>
                <td>{{ $nomina->periodo ?? 'N/A' }}</td>
                <td class="text-right">${{ number_format($nomina->salario_base ?? 0, 2) }}</td>
                <td class="text-right" style="color: #10b981;">+${{ number_format($nomina->bonificaciones ?? 0, 2) }}</td>
                <td class="text-right" style="color: #ef4444;">-${{ number_format($nomina->deducciones ?? 0, 2) }}</td>
                <td class="text-right"><strong>${{ number_format($nomina->salario_neto ?? 0, 2) }}</strong></td>
                <td>
                    <span class="status status-{{ $nomina->estado ?? 'pendiente' }}">
                        {{ ucfirst($nomina->estado ?? 'Pendiente') }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <h3>{{ $nominas->count() }}</h3>
                <p>Total Nóminas</p>
            </div>
            <div class="summary-item">
                <h3>${{ number_format($totalBonificaciones, 2) }}</h3>
                <p>Total Bonificaciones</p>
            </div>
            <div class="summary-item">
                <h3>${{ number_format($totalDeducciones, 2) }}</h3>
                <p>Total Deducciones</p>
            </div>
            <div class="summary-item">
                <h3>${{ number_format($totalNeto, 2) }}</h3>
                <p>Total Neto a Pagar</p>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>SIGRH - Sistema de Recursos Humanos | Documento generado automáticamente</p>
    </div>
</body>
</html>
