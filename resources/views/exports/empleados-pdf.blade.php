<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte de Empleados</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; }
        .header { background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; padding: 20px; margin-bottom: 20px; }
        .header h1 { font-size: 24px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 12px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 15px; padding: 0 10px; }
        .meta span { color: #64748b; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #3b82f6; color: white; padding: 10px 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { padding: 10px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) { background: #f8fafc; }
        .status { padding: 3px 8px; border-radius: 4px; font-size: 9px; font-weight: bold; }
        .status-activo { background: #dcfce7; color: #166534; }
        .status-inactivo { background: #fee2e2; color: #991b1b; }
        .footer { margin-top: 20px; padding-top: 10px; border-top: 1px solid #e2e8f0; text-align: center; color: #64748b; font-size: 9px; }
        .total { background: #f1f5f9; padding: 10px; margin-top: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📋 Reporte de Empleados</h1>
        <p>Sistema Integral de Gestión de Recursos Humanos (SIGRH)</p>
    </div>
    
    <div class="meta">
        <span>Fecha de generación: {{ now()->format('d/m/Y H:i') }}</span>
        <span>Total de empleados: {{ $empleados->count() }}</span>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Cédula</th>
                <th>Nombre Completo</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Departamento</th>
                <th>Cargo</th>
                <th>Fecha Ingreso</th>
                <th>Salario</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $index => $emp)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $emp->cedula }}</td>
                <td><strong>{{ $emp->nombre }} {{ $emp->apellido }}</strong></td>
                <td>{{ $emp->email }}</td>
                <td>{{ $emp->telefono }}</td>
                <td>{{ $emp->departamentoArea->nombre ?? 'N/A' }}</td>
                <td>{{ $emp->cargo->nombre ?? 'N/A' }}</td>
                <td>{{ $emp->fecha_ingreso ? $emp->fecha_ingreso->format('d/m/Y') : 'N/A' }}</td>
                <td>${{ number_format($emp->salario ?? 0, 2) }}</td>
                <td>
                    <span class="status status-{{ $emp->estado ?? 'activo' }}">
                        {{ ucfirst($emp->estado ?? 'Activo') }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="total">
        <strong>Resumen:</strong> 
        Total Empleados: {{ $empleados->count() }} | 
        Activos: {{ $empleados->where('estado', 'activo')->count() }} | 
        Inactivos: {{ $empleados->where('estado', 'inactivo')->count() }} |
        Nómina Total: ${{ number_format($empleados->sum('salario'), 2) }}
    </div>
    
    <div class="footer">
        <p>SIGRH - Sistema de Recursos Humanos | Documento generado automáticamente</p>
    </div>
</body>
</html>
