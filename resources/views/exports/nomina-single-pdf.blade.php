<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Comprobante de Nómina</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1e293b; padding: 20px; }
        .header { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 25px; margin-bottom: 25px; border-radius: 10px; }
        .header h1 { font-size: 22px; margin-bottom: 5px; }
        .header p { opacity: 0.9; font-size: 11px; }
        .header .numero { float: right; font-size: 14px; background: rgba(255,255,255,0.2); padding: 8px 15px; border-radius: 5px; }
        .section { margin-bottom: 20px; }
        .section-title { font-size: 13px; font-weight: bold; color: #10b981; border-bottom: 2px solid #10b981; padding-bottom: 8px; margin-bottom: 15px; }
        .info-grid { display: table; width: 100%; }
        .info-row { display: table-row; }
        .info-label { display: table-cell; width: 40%; padding: 8px 10px; background: #f1f5f9; font-weight: bold; border: 1px solid #e2e8f0; }
        .info-value { display: table-cell; padding: 8px 10px; border: 1px solid #e2e8f0; }
        .payroll-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .payroll-table th { background: #10b981; color: white; padding: 12px; text-align: left; }
        .payroll-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; }
        .payroll-table .amount { text-align: right; font-weight: bold; }
        .payroll-table .positive { color: #10b981; }
        .payroll-table .negative { color: #ef4444; }
        .total-row { background: #f1f5f9; font-size: 14px; }
        .total-row td { font-weight: bold; padding: 15px 12px; }
        .net-pay { background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 20px; border-radius: 10px; text-align: center; margin-top: 20px; }
        .net-pay h2 { font-size: 28px; margin-bottom: 5px; }
        .net-pay p { opacity: 0.9; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 2px solid #e2e8f0; text-align: center; color: #64748b; font-size: 9px; }
        .signature { margin-top: 40px; display: table; width: 100%; }
        .signature-box { display: table-cell; width: 45%; text-align: center; padding-top: 40px; border-top: 1px solid #1e293b; }
        .signature-box p { font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <span class="numero">N° {{ str_pad($nomina->id, 6, '0', STR_PAD_LEFT) }}</span>
        <h1>💰 Comprobante de Nómina</h1>
        <p>Sistema Integral de Gestión de Recursos Humanos (SIGRH)</p>
    </div>
    
    <div class="section">
        <div class="section-title">👤 Datos del Empleado</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Nombre Completo</div>
                <div class="info-value"><strong>{{ $nomina->empleado->nombre_completo ?? 'N/A' }}</strong></div>
            </div>
            <div class="info-row">
                <div class="info-label">Cédula</div>
                <div class="info-value">{{ $nomina->empleado->cedula ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Departamento</div>
                <div class="info-value">{{ $nomina->empleado->departamentoArea->nombre ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Cargo</div>
                <div class="info-value">{{ $nomina->empleado->cargo->nombre ?? 'N/A' }}</div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">📅 Información del Período</div>
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Período</div>
                <div class="info-value">{{ $nomina->periodo ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Fecha de Pago</div>
                <div class="info-value">{{ $nomina->fecha_pago ? $nomina->fecha_pago->format('d/m/Y') : 'Pendiente' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Estado</div>
                <div class="info-value">{{ ucfirst($nomina->estado ?? 'pendiente') }}</div>
            </div>
        </div>
    </div>
    
    <div class="section">
        <div class="section-title">💵 Detalle de Nómina</div>
        <table class="payroll-table">
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th style="text-align: right;">Monto</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Salario Base</td>
                    <td class="amount">${{ number_format($nomina->salario_base ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Bonificaciones</td>
                    <td class="amount positive">+${{ number_format($nomina->bonificaciones ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Horas Extra</td>
                    <td class="amount positive">+${{ number_format($nomina->horas_extra ?? 0, 2) }}</td>
                </tr>
                <tr>
                    <td>Deducciones (ISR, AFP, SFS)</td>
                    <td class="amount negative">-${{ number_format($nomina->deducciones ?? 0, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL NETO A RECIBIR</td>
                    <td class="amount">${{ number_format($nomina->salario_neto ?? 0, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    
    <div class="net-pay">
        <h2>${{ number_format($nomina->salario_neto ?? 0, 2) }}</h2>
        <p>Monto Neto a Pagar</p>
    </div>
    
    <div class="signature">
        <div class="signature-box">
            <p>Firma del Empleado</p>
        </div>
        <div style="display: table-cell; width: 10%;"></div>
        <div class="signature-box">
            <p>Firma RRHH</p>
        </div>
    </div>
    
    <div class="footer">
        <p>Este documento es un comprobante oficial de pago | Generado el {{ now()->format('d/m/Y H:i') }}</p>
        <p>SIGRH - Sistema de Recursos Humanos</p>
    </div>
</body>
</html>
