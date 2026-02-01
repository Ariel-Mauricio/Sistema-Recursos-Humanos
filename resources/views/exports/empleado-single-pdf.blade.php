<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ficha de Empleado</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; padding: 20px; }
        .header { background: linear-gradient(135deg, #3b82f6, #8b5cf6); color: white; padding: 25px; margin-bottom: 25px; border-radius: 10px; }
        .header h1 { font-size: 22px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 11px; }
        .section { margin-bottom: 25px; }
        .section-title { font-size: 14px; font-weight: bold; color: #3b82f6; border-bottom: 2px solid #3b82f6; padding-bottom: 8px; margin-bottom: 15px; }
        .info-grid { display: table; width: 100%; }
        .info-row { display: table-row; }
        .info-label { display: table-cell; width: 35%; padding: 8px 10px; background: #f1f5f9; font-weight: bold; border: 1px solid #e2e8f0; }
        .info-value { display: table-cell; padding: 8px 10px; border: 1px solid #e2e8f0; }
        .avatar { width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6, #8b5cf6); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: bold; float: right; margin: -60px 20px 0 0; }
        .status { padding: 4px 12px; border-radius: 5px; font-size: 10px; font-weight: bold; display: inline-block; }
        .status-activo { background: #dcfce7; color: #166534; }
        .status-inactivo { background: #fee2e2; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f1f5f9; padding: 10px; text-align: left; font-size: 10px; border: 1px solid #e2e8f0; }
        td { padding: 10px; border: 1px solid #e2e8f0; font-size: 10px; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 2px solid #e2e8f0; text-align: center; color: #64748b; font-size: 9px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>👤 Ficha de Empleado</h1>
        <p>Sistema Integral de Gestión de Recursos Humanos (SIGRH)</p>
        <div class="avatar">{{ strtoupper(substr($empleado->nombre, 0, 1)) }}{{ strtoupper(substr($empleado->apellido, 0, 1)) }}</div>
    </div>
    
    <div class="section">
        <div class="section-title">📋 Información Personal</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nombre Completo</div>
                <div class="info-value"><strong>{{ $empleado->nombre }} {{ $empleado->apellido }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Cédula</div>
                <div class="info-value">{{ $empleado->cedula }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $empleado->email }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Teléfono</div>
                <div class="info-value">{{ $empleado->telefono }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Dirección</div>
                <div class="info-value">{{ $empleado->direccion ?? 'No especificada' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Fecha de Nacimiento</div>
                <div class="info-value">{{ $empleado->fecha_nacimiento ? $empleado->fecha_nacimiento->format('d/m/Y') : 'No especificada' }}</div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">💼 Información Laboral</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Departamento</div>
                <div class="info-value">{{ $empleado->departamentoArea->nombre ?? 'No asignado' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Cargo</div>
                <div class="info-value">{{ $empleado->cargo->nombre ?? 'No asignado' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Fecha de Ingreso</div>
                <div class="info-value">{{ $empleado->fecha_ingreso ? $empleado->fecha_ingreso->format('d/m/Y') : 'No especificada' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Salario Base</div>
                <div class="info-value"><strong>${{ number_format($empleado->salario ?? 0, 2) }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Estado</div>
                <div class="info-value">
                    <span class="status status-{{ $empleado->estado ?? 'activo' }}">
                        {{ ucfirst($empleado->estado ?? 'Activo') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    @if($empleado->contratos && $empleado->contratos->count() > 0)
    <div class="section">
        <div class="section-title">📄 Historial de Contratos</div>
        <table>
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Salario</th>
                </tr>
            </thead>
            <tbody>
                @foreach($empleado->contratos as $contrato)
                <tr>
                    <td>{{ $contrato->tipoContrato->nombre ?? 'N/A' }}</td>
                    <td>{{ $contrato->fecha_inicio ? $contrato->fecha_inicio->format('d/m/Y') : 'N/A' }}</td>
                    <td>{{ $contrato->fecha_vencimiento ? $contrato->fecha_vencimiento->format('d/m/Y') : 'Indefinido' }}</td>
                    <td>${{ number_format($contrato->salario ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
    
    <div class="footer">
        <p>Documento generado el {{ now()->format('d/m/Y H:i') }} | SIGRH - Sistema de Recursos Humanos</p>
    </div>
</body>
</html>
