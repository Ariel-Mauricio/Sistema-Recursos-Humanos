<?php

namespace App\Exports;

use App\Models\Nomina;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class NominasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $mes;
    protected $anio;

    public function __construct($mes = null, $anio = null)
    {
        $this->mes = $mes;
        $this->anio = $anio;
    }

    public function collection()
    {
        $query = Nomina::with(['empleado', 'empleado.departamentoArea']);
        
        if ($this->mes && $this->anio) {
            $query->whereMonth('fecha_pago', $this->mes)
                  ->whereYear('fecha_pago', $this->anio);
        }
        
        return $query->orderBy('fecha_pago', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Empleado',
            'Cédula',
            'Departamento',
            'Período',
            'Salario Base',
            'Bonificaciones',
            'Deducciones',
            'Salario Neto',
            'Estado',
            'Fecha Pago'
        ];
    }

    public function map($nomina): array
    {
        return [
            $nomina->id,
            $nomina->empleado->nombre_completo ?? 'N/A',
            $nomina->empleado->cedula ?? 'N/A',
            $nomina->empleado->departamentoArea->nombre ?? 'N/A',
            $nomina->periodo ?? 'N/A',
            number_format($nomina->salario_base ?? 0, 2),
            number_format($nomina->bonificaciones ?? 0, 2),
            number_format($nomina->deducciones ?? 0, 2),
            number_format($nomina->salario_neto ?? 0, 2),
            ucfirst($nomina->estado ?? 'pendiente'),
            $nomina->fecha_pago ? $nomina->fecha_pago->format('d/m/Y') : 'N/A'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '10B981']
                ]
            ],
        ];
    }
}
