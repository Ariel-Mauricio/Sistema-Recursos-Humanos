<?php

namespace App\Exports;

use App\Models\RegistroAsistencia;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AsistenciaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $fechaInicio;
    protected $fechaFin;

    public function __construct($fechaInicio = null, $fechaFin = null)
    {
        $this->fechaInicio = $fechaInicio;
        $this->fechaFin = $fechaFin;
    }

    public function collection()
    {
        $query = RegistroAsistencia::with(['empleado', 'empleado.departamentoArea']);
        
        if ($this->fechaInicio && $this->fechaFin) {
            $query->whereBetween('fecha', [$this->fechaInicio, $this->fechaFin]);
        }
        
        return $query->orderBy('fecha', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Empleado',
            'Cédula',
            'Departamento',
            'Fecha',
            'Hora Entrada',
            'Hora Salida',
            'Horas Trabajadas',
            'Estado'
        ];
    }

    public function map($asistencia): array
    {
        $horasTrabajadas = 0;
        if ($asistencia->hora_entrada && $asistencia->hora_salida) {
            $entrada = \Carbon\Carbon::parse($asistencia->hora_entrada);
            $salida = \Carbon\Carbon::parse($asistencia->hora_salida);
            $horasTrabajadas = $entrada->diffInHours($salida);
        }

        return [
            $asistencia->id,
            $asistencia->empleado->nombre_completo ?? 'N/A',
            $asistencia->empleado->cedula ?? 'N/A',
            $asistencia->empleado->departamentoArea->nombre ?? 'N/A',
            $asistencia->fecha ? $asistencia->fecha->format('d/m/Y') : 'N/A',
            $asistencia->hora_entrada ? \Carbon\Carbon::parse($asistencia->hora_entrada)->format('H:i') : 'N/A',
            $asistencia->hora_salida ? \Carbon\Carbon::parse($asistencia->hora_salida)->format('H:i') : 'N/A',
            $horasTrabajadas . ' hrs',
            $asistencia->hora_entrada && $asistencia->hora_salida ? 'Completo' : 'Incompleto'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '8B5CF6']
                ]
            ],
        ];
    }
}
