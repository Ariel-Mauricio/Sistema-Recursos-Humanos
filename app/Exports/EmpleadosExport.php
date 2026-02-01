<?php

namespace App\Exports;

use App\Models\Empleado;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmpleadosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Empleado::with(['departamentoArea', 'cargo'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Cédula',
            'Nombre',
            'Apellido',
            'Email',
            'Teléfono',
            'Departamento',
            'Cargo',
            'Fecha Ingreso',
            'Salario',
            'Estado'
        ];
    }

    public function map($empleado): array
    {
        return [
            $empleado->id,
            $empleado->cedula,
            $empleado->nombre,
            $empleado->apellido,
            $empleado->email,
            $empleado->telefono,
            $empleado->departamentoArea->nombre ?? 'N/A',
            $empleado->cargo->nombre ?? 'N/A',
            $empleado->fecha_ingreso ? $empleado->fecha_ingreso->format('d/m/Y') : 'N/A',
            number_format($empleado->salario ?? 0, 2),
            ucfirst($empleado->estado ?? 'activo')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '3B82F6']
                ]
            ],
        ];
    }
}
