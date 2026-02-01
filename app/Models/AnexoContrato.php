<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Modelo de Anexo de Contrato
 */
class AnexoContrato extends Model
{
    use HasFactory;

    protected $table = 'anexos_contrato';

    protected $fillable = [
        'contrato_id',
        'titulo',
        'descripcion',
        'documento',
        'tipo',
        'numero_version',
        'fecha_vigencia',
    ];

    protected $casts = [
        'fecha_vigencia' => 'date',
    ];

    public function contrato()
    {
        return $this->belongsTo(Contrato::class);
    }
}
