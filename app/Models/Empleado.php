<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Traits\RegistraActividad;

/**
 * Modelo de Empleado
 * 
 * Representa la información completa de un empleado en el sistema RRHH
 * Incluye datos personales, laborales, contractuales e históricos
 */
class Empleado extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, RegistraActividad;

    /**
     * Tabla de base de datos asociada
     */
    protected $table = 'empleados';

    /**
     * Atributos que pueden ser asignados masivamente
     */
    protected $fillable = [
        'cedula',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'celular',
        'fecha_nacimiento',
        'genero',
        'estado_civil',
        'direccion',
        'ciudad',
        'departamento',
        'pais',
        'foto',
        'estado',
        'fecha_ingreso',
        'departamento_id',
        'cargo_id',
        'supervisor_id',
        'tipo_contrato_id',
        'salario_base',
        'banco',
        'numero_cuenta',
        'afiliacion_seguridad_social',
        'afiliacion_pensional',
        'numero_afiliacion',
        'rh',
        'alergias',
        'contacto_emergencia',
        'telefono_emergencia',
        'datos_personales_actualizados',
        'notas',
    ];

    /**
     * Atributos convertidos a tipos nativos
     */
    protected $casts = [
        'fecha_nacimiento' => 'date',
        'fecha_ingreso' => 'date',
        'datos_personales_actualizados' => 'datetime',
        'salario_base' => 'decimal:2',
    ];

    /**
     * Estados permitidos para empleados
     */
    const ESTADO_ACTIVO = 'activo';
    const ESTADO_SUSPENDIDO = 'suspendido';
    const ESTADO_DESVINCULADO = 'desvinculado';
    const ESTADO_LICENCIA = 'licencia';

    /**
     * Relaciones
     */

    /**
     * Departamento organizacional del empleado (área/división)
     * Nota: No usar 'departamento' ya que existe un campo con ese nombre para dirección geográfica
     */
    public function departamentoArea()
    {
        return $this->belongsTo(Departamento::class, 'departamento_id');
    }

    /**
     * Cargo del empleado
     */
    public function cargo()
    {
        return $this->belongsTo(Cargo::class);
    }

    /**
     * Supervisor directo
     */
    public function supervisor()
    {
        return $this->belongsTo(Empleado::class, 'supervisor_id');
    }

    /**
     * Subordinados del empleado
     */
    public function subordinados()
    {
        return $this->hasMany(Empleado::class, 'supervisor_id');
    }

    /**
     * Tipo de contrato
     */
    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class, 'tipo_contrato_id');
    }

    /**
     * Contratos del empleado
     */
    public function contratos()
    {
        return $this->hasMany(Contrato::class);
    }

    /**
     * Registros de asistencia
     */
    public function registrosAsistencia()
    {
        return $this->hasMany(RegistroAsistencia::class);
    }

    /**
     * Nóminas del empleado
     */
    public function nominas()
    {
        return $this->hasMany(Nomina::class);
    }

    /**
     * Solicitudes de vacaciones
     */
    public function solicitudesVacaciones()
    {
        return $this->hasMany(SolicitudVacaciones::class);
    }

    /**
     * Evaluaciones de desempeño
     */
    public function evaluaciones()
    {
        return $this->hasMany(EvaluacionDesempenio::class);
    }

    /**
     * Objetivos y KPIs
     */
    public function objetivos()
    {
        return $this->hasMany(Objetivo::class);
    }

    /**
     * Capacitaciones
     */
    public function capacitaciones()
    {
        return $this->belongsToMany(Capacitacion::class, 'empleado_capacitacion')
            ->withPivot('fecha_completada', 'certificado')
            ->withTimestamps();
    }

    /**
     * Activos asignados
     */
    public function activos()
    {
        return $this->hasMany(Activo::class);
    }

    /**
     * Incidentes disciplinarios
     */
    public function incidentesDisciplinarios()
    {
        return $this->hasMany(IncidenteDisciplinario::class);
    }

    /**
     * Exámenes médicos
     */
    public function examinenesMedicos()
    {
        return $this->hasMany(ExamenMedico::class);
    }

    /**
     * Accidentes laborales
     */
    public function accidentesLaborales()
    {
        return $this->hasMany(AccidenteLaboral::class);
    }

    /**
     * Historial laboral
     */
    public function historialLaboral()
    {
        return $this->hasMany(HistorialLaboral::class);
    }

    /**
     * Scopes
     */

    /**
     * Filtrar empleados activos
     */
    public function scopeActivos($query)
    {
        return $query->where('estado', self::ESTADO_ACTIVO);
    }

    /**
     * Filtrar por departamento
     */
    public function scopePorDepartamento($query, $departamento_id)
    {
        return $query->where('departamento_id', $departamento_id);
    }

    /**
     * Filtrar por cargo
     */
    public function scopePorCargo($query, $cargo_id)
    {
        return $query->where('cargo_id', $cargo_id);
    }

    /**
     * Métodos personalizados
     */

    /**
     * Obtener nombre completo
     */
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }

    /**
     * Calcular edad
     */
    public function getEdadAttribute()
    {
        if (!$this->fecha_nacimiento) {
            return null;
        }
        return $this->fecha_nacimiento->age;
    }

    /**
     * Calcular antigüedad en años
     */
    public function getAntiguedadAttribute()
    {
        if (!$this->fecha_ingreso) {
            return null;
        }
        return $this->fecha_ingreso->diffInYears(now());
    }

    /**
     * Obtener estado actual
     */
    public function getEstadoEtiquetaAttribute()
    {
        $estados = [
            self::ESTADO_ACTIVO => 'Activo',
            self::ESTADO_SUSPENDIDO => 'Suspendido',
            self::ESTADO_DESVINCULADO => 'Desvinculado',
            self::ESTADO_LICENCIA => 'Licencia',
        ];

        return $estados[$this->estado] ?? 'Desconocido';
    }

    /**
     * Obtener días de vacaciones disponibles
     */
    public function getDiasVacacionesDisponibles()
    {
        // Cálculo simplificado: 15 días anuales
        $diasPorAnio = 15;
        $diasUsados = $this->solicitudesVacaciones()
            ->where('estado', 'aprobada')
            ->sum('dias_solicitados');

        return max(0, ($diasPorAnio * $this->antiguedad) - $diasUsados);
    }

    /**
     * Verificar si el empleado está en periodo de prueba
     */
    public function estaPeriodoPrueba()
    {
        $mesesPrueba = 3;
        return $this->fecha_ingreso->addMonths($mesesPrueba)->isFuture();
    }
}
