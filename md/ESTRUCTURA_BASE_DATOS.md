# 📊 Estructura de Base de Datos - Sistema RRHH

## Diagrama de Relaciones

```
┌─────────────────────────────────────────────────────────────────────────┐
│                      CORE - USUARIOS Y ROLES                            │
├─────────────────────────────────────────────────────────────────────────┤

    ┌──────────────┐
    │    users     │
    ├──────────────┤
    │ id (PK)      │
    │ name         │──┐
    │ email        │  │
    │ password     │  │
    │ created_at   │  │
    └──────────────┘  │
         │1:N         │
         │            │
         │  ┌────────────────────┐
         │  │ roles              │
         │  ├────────────────────┤
         │  │ id (PK)            │
         │  │ name               │
         │  │ description        │
         │  └────────────────────┘
         │
         │  ┌────────────────────┐
         │  │ permissions        │
         │  ├────────────────────┤
         │  │ id (PK)            │
         │  │ name               │
         │  │ description        │
         │  └────────────────────┘

┌─────────────────────────────────────────────────────────────────────────┐
│              ESTRUCTURA ORGANIZACIONAL                                   │
├─────────────────────────────────────────────────────────────────────────┤

    ┌──────────────────┐
    │  departamentos   │
    ├──────────────────┤
    │ id (PK)          │
    │ nombre           │
    │ descripcion      │
    │ presupuesto      │
    │ fecha_creacion   │
    └──────────────────┘
         │1:N
         │
         ├──→ ┌──────────────┐
         │    │   cargos     │
         │    ├──────────────┤
         │    │ id (PK)      │
         │    │ nombre       │
         │    │ descripcion  │
         │    │ salario_min  │
         │    │ salario_max  │
         │    └──────────────┘
         │         │1:N
         │         │
         ├──→ ┌──────────────┐
         │    │  empleados   │
         │    ├──────────────┤
         │    │ id (PK)      │
         │    │ cedula       │
         │    │ nombre       │
         │    │ apellido     │
         │    │ email        │
         │    │ telefono     │
         │    │ departamento_id (FK)
         │    │ cargo_id (FK)
         │    │ supervisor_id (FK)
         │    │ usuario_id (FK)
         │    │ estado       │
         │    │ fecha_nacimiento
         │    │ fecha_inicio │
         │    │ genero       │
         │    │ estado_civil │
         │    │ salario_base │
         │    └──────────────┘
         │
         └──→ ┌────────────────────┐
              │  encuestas_clima   │
              ├────────────────────┤
              │ id (PK)            │
              │ departamento_id(FK)│
              │ fecha              │
              │ descripcion        │
              └────────────────────┘

┌─────────────────────────────────────────────────────────────────────────┐
│                  GESTIÓN DE CONTRATOS                                    │
├─────────────────────────────────────────────────────────────────────────┤

    ┌──────────────────────┐
    │  tipos_contrato      │
    ├──────────────────────┤
    │ id (PK)              │
    │ nombre               │
    │ descripcion          │
    │ duracion_meses       │
    └──────────────────────┘
         │1:N
         │
         ├──→ ┌──────────────────────┐
         │    │    contratos         │
         │    ├──────────────────────┤
         │    │ id (PK)              │
         │    │ empleado_id (FK)     │
         │    │ tipo_contrato_id(FK) │
         │    │ fecha_inicio         │
         │    │ fecha_vencimiento    │
         │    │ salario              │
         │    │ estado               │
         │    │ beneficios           │
         │    │ created_at           │
         │    └──────────────────────┘
         │         │1:N
         │         │
         │    ┌────────────────────┐
         │    │  anexos_contrato   │
         │    ├────────────────────┤
         │    │ id (PK)            │
         │    │ contrato_id (FK)   │
         │    │ descripcion        │
         │    │ valor              │
         │    │ fecha_inicio       │
         │    │ fecha_vencimiento  │
         │    └────────────────────┘
         │
         └──→ ┌──────────────────────┐
              │ cambios_salariales   │
              ├──────────────────────┤
              │ id (PK)              │
              │ contrato_id (FK)     │
              │ salario_anterior     │
              │ salario_nuevo        │
              │ motivo               │
              │ fecha_efectiva       │
              │ aprobado_por         │
              │ fecha_aprobacion     │
              └──────────────────────┘
```

---

## 📋 Tabla de Tablas (28 Total)

### Laravel Core (3)
| Tabla | Propósito | Filas Típicas |
|-------|-----------|---------------|
| `users` | Autenticación de usuarios | 5-100 |
| `cache` | Cache de datos | Dinámico |
| `jobs` | Cola de trabajos | Dinámico |

### Sistema RRHH - Estructura (4)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `departamentos` | Estructura organizacional | 1:N con empleados, cargos |
| `cargos` | Posiciones dentro departamento | 1:N con empleados |
| `tipos_contrato` | Modalidades de contratación | 1:N con contratos |
| `empleados` | Información de empleados | Centro de relaciones (14+) |

### Sistema RRHH - Contratos (3)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `contratos` | Acuerdos laborales | 1:N con cambios_salariales, anexos |
| `anexos_contrato` | Beneficios adicionales | M:1 con contratos |
| `cambios_salariales` | Historial de variaciones | M:1 con contratos |

### Sistema RRHH - Nómina (2)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `nominas` | Registros de pago mensuales | 1:N con detalles_nomina |
| `detalles_nomina` | Conceptos de pago/descuento | M:1 con nominas |

### Sistema RRHH - Asistencia (1)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `registros_asistencia` | Entrada/salida diaria | M:1 con empleados |

### Sistema RRHH - Vacaciones (1)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `solicitudes_vacaciones` | Peticiones de descanso | M:1 con empleados |

### Sistema RRHH - Evaluaciones (2)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `evaluaciones_desempenio` | Evaluación anual | 1:N con objetivos |
| `objetivos` | Metas a evaluar | M:1 con evaluaciones |

### Sistema RRHH - Capacitación (2)
| Tabla | Propósito | Relaciones |
|-------|-----------|-----------|
| `capacitaciones` | Programas de formación | M:N con empleados |
| `empleado_capacitacion` | Asignación de capacitaciones | M:N pivote |

---

## 🔑 Índices Principales

```sql
-- Empleados
ALTER TABLE empleados ADD INDEX idx_departamento (departamento_id);
ALTER TABLE empleados ADD INDEX idx_cargo (cargo_id);
ALTER TABLE empleados ADD INDEX idx_estado (estado);
ALTER TABLE empleados ADD INDEX idx_cedula (cedula);

-- Asistencia
ALTER TABLE registros_asistencia ADD INDEX idx_empleado_fecha (empleado_id, fecha);

-- Nómina
ALTER TABLE nominas ADD INDEX idx_empleado_mes (empleado_id, mes, año);

-- Contratos
ALTER TABLE contratos ADD INDEX idx_empleado_estado (empleado_id, estado);

-- Auditoría
ALTER TABLE auditorias ADD INDEX idx_usuario_fecha (usuario_id, fecha_accion);
```

---

## 📊 Consultas Comunes

### Nómina del Mes para un Empleado
```sql
SELECT n.*, SUM(dn.valor) as total_conceptos
FROM nominas n
LEFT JOIN detalles_nomina dn ON n.id = dn.nomina_id
WHERE n.empleado_id = ? AND MONTH(n.created_at) = MONTH(NOW())
GROUP BY n.id;
```

### Asistencia Mensual
```sql
SELECT empleado_id, 
       DATE(fecha) as dia,
       TIME(hora_entrada) as entrada,
       TIME(hora_salida) as salida,
       horas_trabajadas
FROM registros_asistencia
WHERE empleado_id = ? AND MONTH(fecha) = MONTH(NOW())
ORDER BY fecha DESC;
```

### Empleados por Departamento
```sql
SELECT d.nombre, COUNT(e.id) as total_empleados
FROM departamentos d
LEFT JOIN empleados e ON d.id = e.departamento_id
WHERE e.estado = 'activo'
GROUP BY d.id
ORDER BY total_empleados DESC;
```

---

**Última Actualización**: Enero 2025  
**Estado**: ✅ Producción Listo
