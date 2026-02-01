<?php

namespace App\Exports;

use App\Models\Contrato;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ContratosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Contrato::with(['empleado', 'tipoContrato'])->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Empleado',
            'Cédula',
            'Tipo Contrato',
            'Fecha Inicio',
            'Fecha Vencimiento',
            'Salario',
            'Estado',
            'Días Restantes'
        ];
    }

    public function map($contrato): array
    {
        $diasRestantes = 0;
        $estado = 'Vigente';
        
        if ($contrato->fecha_vencimiento) {
            $diasRestantes = now()->diffInDays($contrato->fecha_vencimiento, false);
            if ($diasRestantes < 0) {
                $estado = 'Vencido';
            } elseif ($diasRestantes <= 30) {
                $estado = 'Por vencer';
            }
        }

        return [
            $contrato->id,
            $contrato->empleado->nombre_completo ?? 'N/A',
            $contrato->empleado->cedula ?? 'N/A',
            $contrato->tipoContrato->nombre ?? 'N/A',
            $contrato->fecha_inicio ? $contrato->fecha_inicio->format('d/m/Y') : 'N/A',
            $contrato->fecha_vencimiento ? $contrato->fecha_vencimiento->format('d/m/Y') : 'Indefinido',
            number_format($contrato->salario ?? 0, 2),
            $estado,
            $diasRestantes > 0 ? $diasRestantes . ' días' : ($diasRestantes < 0 ? 'Vencido' : 'Hoy')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F59E0B']
                ]
            ],
        ];
    }
}
