<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use App\Models\Departamento;
use App\Models\Cargo;
use App\Models\TipoContrato;
use App\Models\Empleado;
use App\Models\ParametroSistema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear roles (idempotente - no falla si ya existen)
        $rolAdmin = Role::firstOrCreate(['name' => 'admin'], ['guard_name' => 'web']);
        $rolRRHH = Role::firstOrCreate(['name' => 'rrhh'], ['guard_name' => 'web']);
        $rolContabilidad = Role::firstOrCreate(['name' => 'contabilidad'], ['guard_name' => 'web']);
        $rolEmpleado = Role::firstOrCreate(['name' => 'empleado'], ['guard_name' => 'web']);
        $rolSupervisor = Role::firstOrCreate(['name' => 'supervisor'], ['guard_name' => 'web']);

        // Crear permisos base
        $this->crearPermisos();

        // Crear usuario administrador (idempotente)
        $admin = User::updateOrCreate(
            ['email' => 'admin@sistema.test'],
            [
                'name' => 'Administrador',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Crear usuario RRHH
        $rrhh = User::updateOrCreate(
            ['email' => 'gerente@sistema.test'],
            [
                'name' => 'Gerente RRHH',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        if (!$rrhh->hasRole('rrhh')) {
            $rrhh->assignRole('rrhh');
        }

        // Crear usuario Supervisor/Jefe
        $jefe = User::updateOrCreate(
            ['email' => 'jefe@sistema.test'],
            [
                'name' => 'Jefe Departamento',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        if (!$jefe->hasRole('supervisor')) {
            $jefe->assignRole('supervisor');
        }

        // Crear usuario Empleado
        $empleado_user = User::updateOrCreate(
            ['email' => 'empleado@sistema.test'],
            [
                'name' => 'Empleado Estándar',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        if (!$empleado_user->hasRole('empleado')) {
            $empleado_user->assignRole('empleado');
        }

        // Crear usuario Contabilidad
        $contabilidad = User::updateOrCreate(
            ['email' => 'contabilidad@sistema.test'],
            [
                'name' => 'Contador',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        if (!$contabilidad->hasRole('contabilidad')) {
            $contabilidad->assignRole('contabilidad');
        }

        // Crear tipos de contrato (idempotente)
        TipoContrato::firstOrCreate(
            ['nombre' => 'Indefinido'],
            ['descripcion' => 'Contrato laboral indefinido', 'es_indefinido' => true]
        );

        TipoContrato::firstOrCreate(
            ['nombre' => 'Término Fijo'],
            ['descripcion' => 'Contrato por tiempo determinado', 'duracion_dias' => 365, 'es_indefinido' => false, 'requiere_renovacion' => true]
        );

        TipoContrato::firstOrCreate(
            ['nombre' => 'Aprendizaje'],
            ['descripcion' => 'Contrato de aprendizaje', 'duracion_dias' => 180]
        );

        TipoContrato::firstOrCreate(
            ['nombre' => 'Obra o Labor'],
            ['descripcion' => 'Contrato por obra o labor contratada']
        );

        // Crear cargos (idempotente)
        $cargoGerente = Cargo::firstOrCreate(
            ['nombre' => 'Gerente General'],
            ['descripcion' => 'Gerente General de la Empresa', 'salario_minimo' => 3000000, 'salario_maximo' => 5000000, 'nivel_jerarquico' => 1, 'requiere_titulo' => true, 'estado' => 'activo']
        );

        $cargoRRHH = Cargo::firstOrCreate(
            ['nombre' => 'Gerente de Recursos Humanos'],
            ['descripcion' => 'Gestor de Recursos Humanos', 'salario_minimo' => 2500000, 'salario_maximo' => 4000000, 'nivel_jerarquico' => 2, 'requiere_titulo' => true, 'estado' => 'activo']
        );

        $cargoEmpleado = Cargo::firstOrCreate(
            ['nombre' => 'Empleado Administrativo'],
            ['descripcion' => 'Empleado del área administrativa', 'salario_minimo' => 1200000, 'salario_maximo' => 2000000, 'nivel_jerarquico' => 5, 'estado' => 'activo']
        );

        $cargoTecnico = Cargo::firstOrCreate(
            ['nombre' => 'Técnico'],
            ['descripcion' => 'Técnico especializado', 'salario_minimo' => 1500000, 'salario_maximo' => 2500000, 'nivel_jerarquico' => 4, 'requiere_titulo' => true, 'estado' => 'activo']
        );

        // Crear departamentos (idempotente)
        $deptGerencia = Departamento::firstOrCreate(
            ['nombre' => 'Gerencia'],
            ['descripcion' => 'Área de Gerencia Ejecutiva', 'estado' => 'activo', 'presupuesto_anual' => 50000000]
        );

        $deptRRHH = Departamento::firstOrCreate(
            ['nombre' => 'Recursos Humanos'],
            ['descripcion' => 'Departamento de Recursos Humanos', 'estado' => 'activo', 'presupuesto_anual' => 30000000]
        );

        $deptAdministrativo = Departamento::firstOrCreate(
            ['nombre' => 'Administrativo'],
            ['descripcion' => 'Área Administrativa', 'estado' => 'activo', 'presupuesto_anual' => 20000000]
        );

        $deptOperativo = Departamento::firstOrCreate(
            ['nombre' => 'Operativo'],
            ['descripcion' => 'Área Operativa y Técnica', 'estado' => 'activo', 'presupuesto_anual' => 40000000]
        );

        // Crear empleados de prueba (idempotente)
        $empleado1 = Empleado::firstOrCreate(
            ['cedula' => '1000000001'],
            ['nombre' => 'Juan', 'apellido' => 'Pérez', 'email' => 'juan.perez@empresa.local', 'telefono' => '6015551234', 'celular' => '3101234567', 'fecha_nacimiento' => '1985-05-15', 'genero' => 'M', 'estado_civil' => 'Casado', 'direccion' => 'Calle 100 # 50-30', 'ciudad' => 'Bogotá', 'departamento' => 'Cundinamarca', 'fecha_ingreso' => now()->subYears(3), 'departamento_id' => $deptGerencia->id, 'cargo_id' => $cargoGerente->id, 'tipo_contrato_id' => 1, 'salario_base' => 4000000, 'banco' => 'Banco Bogotá', 'numero_cuenta' => '123456789', 'rh' => 'O+', 'estado' => 'activo']
        );

        $empleado2 = Empleado::firstOrCreate(
            ['cedula' => '1000000002'],
            ['nombre' => 'María', 'apellido' => 'García', 'email' => 'maria.garcia@empresa.local', 'telefono' => '6015559999', 'celular' => '3109999999', 'fecha_nacimiento' => '1990-08-20', 'genero' => 'F', 'estado_civil' => 'Soltero', 'direccion' => 'Calle 80 # 30-50', 'ciudad' => 'Bogotá', 'departamento' => 'Cundinamarca', 'fecha_ingreso' => now()->subYears(2), 'departamento_id' => $deptRRHH->id, 'cargo_id' => $cargoRRHH->id, 'tipo_contrato_id' => 1, 'salario_base' => 3500000, 'banco' => 'Davivienda', 'numero_cuenta' => '987654321', 'rh' => 'A+', 'estado' => 'activo']
        );

        $empleado3 = Empleado::firstOrCreate(
            ['cedula' => '1000000003'],
            ['nombre' => 'Carlos', 'apellido' => 'López', 'email' => 'carlos.lopez@empresa.local', 'celular' => '3105555555', 'fecha_nacimiento' => '1992-03-10', 'genero' => 'M', 'estado_civil' => 'Soltero', 'direccion' => 'Calle 60 # 20-40', 'ciudad' => 'Bogotá', 'departamento' => 'Cundinamarca', 'fecha_ingreso' => now()->subMonths(6), 'departamento_id' => $deptAdministrativo->id, 'cargo_id' => $cargoEmpleado->id, 'supervisor_id' => $empleado2->id, 'tipo_contrato_id' => 1, 'salario_base' => 1800000, 'rh' => 'B+', 'estado' => 'activo']
        );

        $empleado4 = Empleado::firstOrCreate(
            ['cedula' => '1000000004'],
            ['nombre' => 'Ana', 'apellido' => 'Martínez', 'email' => 'ana.martinez@empresa.local', 'celular' => '3107777777', 'fecha_nacimiento' => '1988-12-25', 'genero' => 'F', 'estado_civil' => 'Casado', 'direccion' => 'Calle 40 # 15-25', 'ciudad' => 'Bogotá', 'departamento' => 'Cundinamarca', 'fecha_ingreso' => now()->subMonths(8), 'departamento_id' => $deptOperativo->id, 'cargo_id' => $cargoTecnico->id, 'supervisor_id' => $empleado1->id, 'tipo_contrato_id' => 2, 'salario_base' => 2200000, 'rh' => 'O-', 'estado' => 'activo']
        );

        // Actualizar departamentos con gerentes
        $deptGerencia->update(['gerente_id' => $empleado1->id]);
        $deptRRHH->update(['gerente_id' => $empleado2->id]);

        // Crear usuarios para empleados (idempotente)
        $userMaria = User::updateOrCreate(
            ['email' => 'maria.garcia@empresa.local'],
            ['name' => 'María García', 'password' => bcrypt('password'), 'email_verified_at' => now()]
        );
        if (!$userMaria->hasRole('supervisor')) {
            $userMaria->assignRole('supervisor');
        }

        $userCarlos = User::updateOrCreate(
            ['email' => 'carlos.lopez@empresa.local'],
            ['name' => 'Carlos López', 'password' => bcrypt('password'), 'email_verified_at' => now()]
        );
        if (!$userCarlos->hasRole('empleado')) {
            $userCarlos->assignRole('empleado');
        }

        // Crear parámetros del sistema
        $this->crearParametrosSistema();
    }

    /**
     * Crear permisos del sistema
     */
    private function crearPermisos(): void
    {
        $permisos = [
            // Empleados
            'empleados.ver',
            'empleados.crear',
            'empleados.editar',
            'empleados.eliminar',
            'empleados.exportar',
            
            // Nómina
            'nomina.ver',
            'nomina.crear',
            'nomina.generar',
            'nomina.aprobar',
            'nomina.eliminar',
            'nomina.exportar',
            
            // Asistencia
            'asistencia.ver',
            'asistencia.registrar',
            'asistencia.editar',
            'asistencia.justificar',
            
            // Vacaciones
            'vacaciones.ver',
            'vacaciones.solicitar',
            'vacaciones.aprobar',
            'vacaciones.rechazar',
            
            // Evaluaciones
            'evaluaciones.ver',
            'evaluaciones.crear',
            'evaluaciones.editar',
            'evaluaciones.compartir',
            
            // Contratos
            'contratos.ver',
            'contratos.crear',
            'contratos.editar',
            'contratos.firmar',
            'contratos.renovar',
            
            // Capacitaciones
            'capacitaciones.ver',
            'capacitaciones.crear',
            'capacitaciones.editar',
            'capacitaciones.asignar',
            
            // Documentos
            'documentos.ver',
            'documentos.subir',
            'documentos.descargar',
            'documentos.eliminar',
            
            // Reportes
            'reportes.ver',
            'reportes.exportar',
            
            // Configuración
            'configuracion.ver',
            'configuracion.editar',
            'parametros.editar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso], ['guard_name' => 'web']);
        }

        // Asignar permisos a roles
        Role::findByName('admin')->givePermissionTo(Permission::all());
        
        Role::findByName('rrhh')->givePermissionTo([
            'empleados.ver', 'empleados.crear', 'empleados.editar', 'empleados.exportar',
            'asistencia.ver', 'asistencia.registrar', 'asistencia.editar',
            'vacaciones.ver', 'vacaciones.aprobar', 'vacaciones.rechazar',
            'evaluaciones.ver', 'evaluaciones.crear', 'evaluaciones.editar',
            'contratos.ver', 'contratos.crear', 'contratos.editar', 'contratos.renovar',
            'capacitaciones.ver', 'capacitaciones.crear', 'capacitaciones.asignar',
            'documentos.ver', 'documentos.subir', 'documentos.descargar',
            'reportes.ver', 'reportes.exportar',
        ]);

        Role::findByName('contabilidad')->givePermissionTo([
            'nomina.ver', 'nomina.crear', 'nomina.generar', 'nomina.aprobar', 'nomina.exportar',
            'empleados.ver', 'empleados.exportar',
            'reportes.ver', 'reportes.exportar',
            'contratos.ver',
        ]);

        Role::findByName('supervisor')->givePermissionTo([
            'empleados.ver',
            'asistencia.ver', 'asistencia.registrar',
            'vacaciones.ver', 'vacaciones.aprobar',
            'evaluaciones.ver', 'evaluaciones.crear',
            'reportes.ver',
        ]);

        Role::findByName('empleado')->givePermissionTo([
            'vacaciones.solicitar',
            'documentos.ver', 'documentos.descargar',
            'reportes.ver',
        ]);
    }

    /**
     * Crear parámetros del sistema
     */
    private function crearParametrosSistema(): void
    {
        $parametros = [
            [
                'clave' => ParametroSistema::DIAS_VACACIONES_ANUALES,
                'valor' => 15,
                'tipo' => 'number',
                'descripcion' => 'Días de vacaciones anuales para empleados',
                'modulo' => 'nomina',
            ],
            [
                'clave' => ParametroSistema::PORCENTAJE_APORTE_PENSIONAL,
                'valor' => 8,
                'tipo' => 'number',
                'descripcion' => 'Porcentaje de aporte pensional del empleado',
                'modulo' => 'nomina',
            ],
            [
                'clave' => ParametroSistema::PORCENTAJE_APORTE_SALUD,
                'valor' => 4,
                'tipo' => 'number',
                'descripcion' => 'Porcentaje de aporte a salud del empleado',
                'modulo' => 'nomina',
            ],
            [
                'clave' => ParametroSistema::IMPUESTO_RENTA_MINIMO,
                'valor' => 1300000,
                'tipo' => 'number',
                'descripcion' => 'Salario mínimo para retención en la fuente',
                'modulo' => 'nomina',
            ],
            [
                'clave' => ParametroSistema::MONEDA_SISTEMA,
                'valor' => 'COP',
                'tipo' => 'string',
                'descripcion' => 'Moneda del sistema',
                'modulo' => 'sistema',
            ],
            [
                'clave' => ParametroSistema::PAIS_OPERACION,
                'valor' => 'Colombia',
                'tipo' => 'string',
                'descripcion' => 'País de operación',
                'modulo' => 'sistema',
            ],
            [
                'clave' => ParametroSistema::HORA_ENTRADA_ESPERADA,
                'valor' => '08:00',
                'tipo' => 'string',
                'descripcion' => 'Hora de entrada esperada',
                'modulo' => 'asistencia',
            ],
            [
                'clave' => ParametroSistema::HORA_SALIDA_ESPERADA,
                'valor' => '17:00',
                'tipo' => 'string',
                'descripcion' => 'Hora de salida esperada',
                'modulo' => 'asistencia',
            ],
            [
                'clave' => ParametroSistema::MINUTOS_TOLERANCIA,
                'valor' => 15,
                'tipo' => 'number',
                'descripcion' => 'Minutos de tolerancia para entrada',
                'modulo' => 'asistencia',
            ],
            [
                'clave' => ParametroSistema::DESCANSO_MINUTOS,
                'valor' => 60,
                'tipo' => 'number',
                'descripcion' => 'Tiempo de descanso en minutos',
                'modulo' => 'asistencia',
            ],
        ];

        foreach ($parametros as $parametro) {
            ParametroSistema::firstOrCreate(['clave' => $parametro['clave']], $parametro);
        }
    }
}
