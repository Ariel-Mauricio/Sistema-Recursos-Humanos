# 🔌 Rutas y Endpoints - Sistema RRHH

## 📍 Rutas Base

```
Base URL: http://localhost:8000
Autenticación: Session-based (Breeze)
CSRF: Token requerido en POST/PUT/DELETE
```

---

## 🔐 Rutas de Autenticación

### GET /
Página de inicio (redirige a dashboard si está autenticado)

### GET /login
Formulario de login

### POST /login
Procesar login (parámetros: email, password, remember opcional)

### GET /register
Formulario de registro

### POST /register
Procesar registro (parámetros: name, email, password, password_confirmation)

### POST /logout
Cerrar sesión (Headers: X-CSRF-TOKEN)

---

## 📊 Dashboard

### GET /dashboard
Dashboard principal con 7 KPIs
- Empleados activos
- Asistencia del día
- Nóminas generadas
- Vacaciones pendientes
- Contratos vigentes
- Incidentes del mes
- Evaluaciones pendientes
- Gráfico por departamento

---

## 👥 Empleados

### GET /empleados
Listar empleados (paginado, 15 por página)
```
Query Parameters:
- buscar (optional): Búsqueda en nombre/apellido/email
- estado (optional): activo|inactivo|suspendido
- departamento_id (optional): Filtro por departamento
- page (optional): Número de página
```

### GET /empleados/create
Formulario crear empleado

### POST /empleados
Crear nuevo empleado (parámetros: cedula, nombre, apellido, email, telefono, fecha_nacimiento, genero, estado_civil, direccion, departamento_id, cargo_id, tipo_contrato_id, salario_base, fecha_inicio)

### GET /empleados/{id}
Ver detalle de empleado (con tabs: información personal, empleo, contratos, nóminas, vacaciones, evaluaciones)

### GET /empleados/{id}/edit
Formulario editar empleado

### PUT /empleados/{id}
Actualizar empleado

### DELETE /empleados/{id}
Eliminar empleado

---

## 💰 Nómina

### GET /nomina
Listar nóminas (paginado, Query: mes, año, estado, empleado_id, page)

### GET /nomina/create
Formulario crear nómina

### POST /nomina
Generar nómina (Body: mes, año, empleados[])
- Calcula salario base
- Impuesto progresivo (5 tramos)
- Aportes SGSSS (4%)
- Aporte pensional (4%)
- Aporte SARLAFT (0.4%)
- Bonificaciones y descuentos
- Neto a pagar

### GET /nomina/{id}
Ver detalle de nómina (información, detalles de cálculo, estado, botones de acción)

### PUT /nomina/{id}/aprobar
Aprobar nómina (Body: observaciones opcional)
- Cambio de estado: generar → aprobada

### PUT /nomina/{id}/pagar
Procesar pago de nómina (Body: referencia_bancaria opcional, observaciones opcional)
- Cambio de estado: aprobada → pagada

---

## 🕐 Asistencia

### GET /asistencia
Listar registros de asistencia (Query: empleado_id, fecha, mes, año, page)

### POST /asistencia
Registrar entrada/salida (Body: empleado_id, tipo, hora opcional)
- Calcula horas trabajadas
- Variación respecto a horario base
- Detecta retrasos

### GET /asistencia/modal-registro
Modal para registro rápido

### DELETE /asistencia/{id}
Eliminar registro de asistencia

---

## 🏖️ Vacaciones

### GET /vacaciones
Listar solicitudes de vacaciones (Query: estado, empleado_id, mes, page)

### GET /vacaciones/create
Formulario solicitar vacaciones

### POST /vacaciones
Crear solicitud (Body: fecha_inicio, fecha_fin, dias_solicitados, observaciones opcional)
- Valida días disponibles
- Calcula variaciones de fechas
- Genera alertas si es necesario

### GET /vacaciones/{id}
Ver detalle de solicitud

### PUT /vacaciones/{id}/aprobar
Aprobar solicitud (Body: observaciones opcional)

### PUT /vacaciones/{id}/rechazar
Rechazar solicitud (Body: motivo, observaciones opcional)

---

## ⭐ Evaluaciones

### GET /evaluaciones
Listar evaluaciones (Query: empleado_id, periodo, estado, page)

### GET /evaluaciones/create
Formulario crear evaluación

### POST /evaluaciones
Crear evaluación (Body: empleado_id, evaluador_id, periodo, puntuacion_total, comentarios, objetivos[])

### GET /evaluaciones/{id}
Ver evaluación

### GET /evaluaciones/{id}/edit
Editar evaluación

### PUT /evaluaciones/{id}
Actualizar evaluación

### DELETE /evaluaciones/{id}
Eliminar evaluación

---

## 📄 Contratos

### GET /contratos
Listar contratos (Query: empleado_id, estado, tipo_contrato_id, page)

### GET /contratos/create
Formulario crear contrato

### POST /contratos
Crear contrato (Body: empleado_id, tipo_contrato_id, fecha_inicio, fecha_vencimiento, salario, beneficios)

### GET /contratos/{id}
Ver detalle (información, cambios salariales, anexos, opciones)

### GET /contratos/{id}/edit
Editar contrato

### PUT /contratos/{id}
Actualizar contrato

### PUT /contratos/{id}/renovar
Renovar contrato (Body: fecha_vencimiento_nuevo, salario_nuevo opcional, cambios opcional)

### DELETE /contratos/{id}
Eliminar contrato

### POST /contratos/{id}/anexos
Agregar anexo (Body: descripcion, valor, fecha_inicio, fecha_vencimiento)

### PUT /contratos/{id}/cambiar-salario
Registrar cambio salarial (Body: salario_nuevo, motivo, fecha_efectiva)
- Genera registro en cambios_salariales
- Auditoría de cambios

---

## 🎓 Capacitaciones

### GET /capacitaciones
Listar capacitaciones (Query: estado, page)

### GET /capacitaciones/create
Formulario crear capacitación

### POST /capacitaciones
Crear capacitación (Body: nombre, descripcion, fecha_inicio, fecha_fin, duracion_horas, instructor, costo, estado)

### GET /capacitaciones/{id}
Ver capacitación

### POST /capacitaciones/{id}/asignar-empleados
Asignar empleados (Body: empleados[])

### PUT /capacitaciones/{id}
Actualizar capacitación

### DELETE /capacitaciones/{id}
Eliminar capacitación

---

## 📋 Documentos

### GET /documentos
Listar documentos (Query: tipo, empleado_id, page)

### POST /documentos
Cargar documento (Body multipart/form-data: empleado_id, tipo, nombre, archivo, fecha_vencimiento opcional, descripcion opcional)
- Guarda en: storage/app/documentos/

### GET /documentos/{id}
Descargar documento

### DELETE /documentos/{id}
Eliminar documento

---

## 📊 Reportes

### GET /reportes
Página de reportes

### GET /reportes/nómina
Reporte de nómina (Query: mes, año, formato[html|excel|pdf])

### GET /reportes/asistencia
Reporte de asistencia (Query: mes, año, departamento_id opcional, formato opcional)

### GET /reportes/vacaciones
Reporte de vacaciones (Query: año, estado opcional, formato opcional)

### GET /reportes/evaluaciones
Reporte de evaluaciones (Query: periodo, departamento_id opcional, formato opcional)

### GET /reportes/personal
Reporte de personal (Query: estado opcional, departamento_id opcional, cargo_id opcional, formato opcional)

---

## ⚙️ Configuración

### GET /configuracion
Ver parámetros del sistema

### PUT /configuracion/{id}
Actualizar parámetro (Body: valor)
- TRAMO_IMPUESTO_1, TRAMO_IMPUESTO_2, ...
- PORCENTAJE_SGSSS, PORCENTAJE_PENSION
- DIAS_VACACIONES_ANUALES, MINUTOS_TOLERANCIA_ENTRADA

---

## 👤 Perfil

### GET /profile
Ver perfil del usuario actual

### GET /profile/edit
Formulario editar perfil

### PUT /profile
Actualizar perfil (Body: name, email)

### DELETE /profile
Eliminar cuenta del usuario

---

## 🔄 Códigos HTTP

| Código | Significado |
|--------|-----------|
| 200 | OK - Solicitud exitosa |
| 201 | Created - Recurso creado |
| 400 | Bad Request - Datos inválidos |
| 401 | Unauthorized - No autenticado |
| 403 | Forbidden - Sin permisos |
| 404 | Not Found - Recurso no encontrado |
| 422 | Unprocessable Entity - Validación falló |
| 500 | Internal Server Error - Error del servidor |

---

## 📝 Headers Requeridos

### POST/PUT/DELETE
```
Content-Type: application/x-www-form-urlencoded
X-CSRF-TOKEN: {{ csrf_token() }}
```

### Session
```
Cookie: XSRF-TOKEN
Cookie: laravel_session
```

---

## 📱 Ejemplos de Uso (cURL)

### Crear Empleado
```bash
curl -X POST http://localhost:8000/empleados \
  -H "X-CSRF-TOKEN: token_aqui" \
  -H "Content-Type: application/x-www-form-urlencoded" \
  -d "cedula=1234567890&nombre=Juan&apellido=Pérez&email=juan@example.com"
```

### Listar Nóminas
```bash
curl http://localhost:8000/nomina?mes=1&año=2024
```

### Registrar Asistencia
```bash
curl -X POST http://localhost:8000/asistencia \
  -H "X-CSRF-TOKEN: token_aqui" \
  -d "empleado_id=1&tipo=entrada"
```

---

**Última Actualización**: Enero 2025  
**Versión**: 1.0  
**Estado**: ✅ Producción Listo
