# 🏢 Sistema de Gestión de Recursos Humanos

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5.0-646CFF?style=for-the-badge&logo=vite&logoColor=white)

**Sistema integral para la gestión de recursos humanos empresariales**

[🚀 Características](#-características) •
[📦 Instalación](#-instalación) •
[🏗️ Arquitectura](#️-arquitectura) •
[📊 Base de Datos](#-base-de-datos) •
[🔐 Roles y Permisos](#-roles-y-permisos)

</div>

---

## 📋 Descripción

Sistema completo de gestión de recursos humanos desarrollado con **Laravel 11**, diseñado para empresas que buscan automatizar y optimizar sus procesos de RRHH. Incluye gestión de empleados, nóminas, asistencia, vacaciones, evaluaciones de desempeño, contratos laborales y mucho más.

**Estado**: ✅ **Producción Listo**  
**Versión**: 1.0  
**Última Actualización**: Enero 2025

---

## ✨ Características

### 📊 Dashboard Inteligente
- **7 KPIs en tiempo real**: Empleados activos, asistencia del día, nóminas generadas, vacaciones pendientes, contratos vigentes, incidentes del mes, evaluaciones pendientes
- Gráficos interactivos con Chart.js
- Resumen ejecutivo personalizado por rol

### 👥 Gestión de Empleados
- CRUD completo de empleados con 18+ campos
- Perfil detallado con foto
- Historial laboral completo
- Estructura jerárquica (supervisores)
- Filtros avanzados por departamento, cargo y estado
- Exportación a Excel

### 💰 Nómina y Compensaciones
- Cálculo automático de nómina mensual
- **Sistema tributario colombiano** con 5 escalas progresivas
- Deducciones automáticas (SGSSS, pensión, fondo de solidaridad)
- Flujo de aprobación: Generar → Aprobar → Pagar
- Detalle de devengados y descuentos
- Exportación a Excel

### ⏰ Control de Asistencia
- Registro de entrada y salida
- Cálculo automático de horas trabajadas
- Detección de retrasos
- Reportes de asistencia por período
- Exportación de datos

### 🏖️ Gestión de Vacaciones
- Solicitud de vacaciones online
- Flujo de aprobación multinivel
- Cálculo automático de días disponibles
- Calendario de ausencias
- Historial de solicitudes

### 📝 Contratos Laborales
- Múltiples tipos de contrato (indefinido, fijo, obra/labor, aprendizaje)
- Versionado de contratos
- Anexos y modificaciones
- Alertas de vencimiento
- Generación de documentos

### 📈 Evaluaciones de Desempeño
- Evaluaciones periódicas configurables
- Sistema de objetivos SMART
- Competencias y habilidades
- Retroalimentación 360°
- Planes de desarrollo

### 🎓 Capacitaciones
- Catálogo de cursos
- Inscripción de empleados
- Seguimiento de certificaciones
- Historial de formación
- Evaluación de impacto

### 📁 Gestión Documental
- Almacenamiento seguro de documentos
- Categorización por tipo
- Control de versiones
- Permisos de acceso

### 🏥 Salud Ocupacional
- Exámenes médicos
- Registro de accidentes laborales
- Seguimiento de incidentes
- Reportes de seguridad

### 📊 Reportes y Exportaciones
- Reportes dinámicos
- Exportación a Excel (Maatwebsite)
- Filtros personalizados
- Gráficos estadísticos

### 🔒 Seguridad
- Autenticación robusta
- Sistema de roles y permisos (Spatie)
- Auditoría de acciones
- Protección CSRF

---

## 🛠️ Stack Tecnológico

| Tecnología | Versión | Uso |
|------------|---------|-----|
| **Laravel** | 11.x | Framework PHP |
| **PHP** | 8.3+ | Lenguaje backend |
| **MySQL** | 8.0+ | Base de datos |
| **Tailwind CSS** | 3.x | Estilos |
| **Alpine.js** | 3.x | Interactividad |
| **Vite** | 5.x | Build tool |
| **Chart.js** | 4.x | Gráficos |
| **Spatie Permission** | 6.x | Roles y permisos |
| **Maatwebsite Excel** | 3.x | Exportaciones |
| **DomPDF** | 2.x | Generación PDFs |

---

## 📦 Instalación

### Requisitos Previos
- PHP >= 8.3
- Composer
- Node.js >= 18
- MySQL >= 8.0
- Git

### Pasos de Instalación

```bash
# 1. Clonar el repositorio
git clone https://github.com/tu-usuario/Sistema-Recursos-Humanos.git
cd Sistema-Recursos-Humanos

# 2. Instalar dependencias de PHP
composer install

# 3. Instalar dependencias de Node.js
npm install

# 4. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 5. Configurar la base de datos en .env
# DB_DATABASE=sistema_rrhh
# DB_USERNAME=tu_usuario
# DB_PASSWORD=tu_contraseña

# 6. Ejecutar migraciones y seeders
php artisan migrate --seed

# 7. Compilar assets
npm run build

# 8. Iniciar el servidor
php artisan serve
```

### Acceso al Sistema
```
URL:      http://localhost:8000
Email:    admin@sistema.test
Password: password
```

---

## 🏗️ Arquitectura del Proyecto

```
📦 sistema-recursos-humanos/
├── 📂 app/
│   ├── 📂 Http/
│   │   ├── 📂 Controllers/      # 13+ Controladores
│   │   │   ├── DashboardController.php
│   │   │   ├── EmpleadoController.php
│   │   │   ├── NominaController.php
│   │   │   ├── AsistenciaController.php
│   │   │   ├── VacacionesController.php
│   │   │   ├── EvaluacionController.php
│   │   │   ├── ContratoController.php
│   │   │   └── ...
│   │   └── 📂 Requests/         # Form Requests (Validación)
│   ├── 📂 Models/               # 26 Modelos Eloquent
│   │   ├── Empleado.php         # 14+ relaciones
│   │   ├── Nomina.php
│   │   ├── Contrato.php
│   │   ├── Departamento.php
│   │   └── ...
│   ├── 📂 Services/             # Lógica de negocio
│   ├── 📂 Exports/              # Exportaciones Excel
│   ├── 📂 Policies/             # Autorización
│   └── 📂 Traits/               # Traits reutilizables
├── 📂 database/
│   ├── 📂 migrations/           # 28 Migraciones
│   ├── 📂 seeders/              # Datos de prueba
│   └── 📂 factories/            # Factories para testing
├── 📂 resources/
│   ├── 📂 views/                # 15+ Templates Blade
│   │   ├── layouts/
│   │   ├── components/
│   │   ├── dashboard/
│   │   ├── empleados/
│   │   └── ...
│   ├── 📂 css/
│   └── 📂 js/
├── 📂 routes/
│   ├── web.php                  # Rutas principales
│   └── auth.php                 # Rutas autenticación
└── 📂 md/                       # Documentación
```

---

## 📊 Base de Datos

### Diagrama ER (Simplificado)

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│  Departamentos  │────▶│    Empleados    │◀────│     Cargos      │
└─────────────────┘     └────────┬────────┘     └─────────────────┘
                                 │
        ┌────────────────────────┼────────────────────────┐
        │                        │                        │
        ▼                        ▼                        ▼
┌───────────────┐       ┌───────────────┐       ┌───────────────┐
│   Contratos   │       │    Nóminas    │       │  Asistencia   │
└───────┬───────┘       └───────┬───────┘       └───────────────┘
        │                       │
        ▼                       ▼
┌───────────────┐       ┌───────────────┐
│ TiposContrato │       │ DetalleNomina │
└───────────────┘       └───────────────┘
```

### Módulos y Tablas (28 Migraciones)

| Módulo | Tablas |
|--------|--------|
| **Core Laravel** | users, cache, jobs |
| **Organización** | departamentos, cargos, empleados |
| **Contratos** | tipos_contrato, contratos, anexos_contrato, cambios_salariales |
| **Nómina** | nominas, detalles_nomina |
| **Asistencia** | registros_asistencia |
| **Vacaciones** | solicitudes_vacaciones |
| **Desempeño** | evaluaciones_desempenio, objetivos |
| **Capacitación** | capacitaciones, empleado_capacitacion |
| **Salud Ocupacional** | examenes_medicos, accidentes_laborales, incidentes_disciplinarios |
| **Documentos** | documentos, activos |
| **Clima Laboral** | encuestas_clima_laboral, preguntas_encuesta, respuestas_encuesta |
| **Sistema** | auditorias, parametros_sistema, historial_laboral |
| **Permisos** | roles, permissions (Spatie) |

---

## 🔐 Roles y Permisos

Sistema de autorización implementado con **Spatie Permission**.

### Roles Disponibles

| Rol | Descripción | Nivel de Acceso |
|-----|-------------|-----------------|
| 🔴 **Super Admin** | Acceso total al sistema | Todos los permisos |
| 🟠 **Gerente RRHH** | Gestión completa de RRHH | empleado.*, nomina.*, contrato.*, evaluacion.* |
| 🟡 **Jefe Departamento** | Gestión de su equipo | Ver empleados, aprobar vacaciones, evaluar |
| 🟢 **Empleado** | Acceso básico | Ver perfil, solicitar vacaciones, ver nómina |
| ⚪ **Invitado** | Solo lectura | Ver dashboard limitado |

### Permisos Disponibles (40+)

```
📋 Empleados:    empleado.ver, empleado.crear, empleado.editar, empleado.eliminar
💰 Nómina:       nomina.ver, nomina.generar, nomina.aprobar, nomina.pagar
⏰ Asistencia:   asistencia.ver, asistencia.registrar, asistencia.reportes
🏖️ Vacaciones:   vacaciones.ver, vacaciones.solicitar, vacaciones.aprobar
📈 Evaluación:   evaluacion.ver, evaluacion.crear, evaluacion.calificar
📝 Contratos:    contrato.ver, contrato.crear, contrato.editar
🎓 Capacitación: capacitacion.ver, capacitacion.inscribir, capacitacion.evaluar
📁 Documentos:   documento.ver, documento.subir, documento.eliminar
📊 Reportes:     reporte.ver, reporte.exportar
⚙️ Config:       configuracion.ver, configuracion.editar
```

---

## 🔗 Rutas Principales

```
📊 Dashboard
GET    /dashboard                    # Dashboard principal

👥 Empleados
GET    /empleados                    # Listar empleados
POST   /empleados                    # Crear empleado
GET    /empleados/{id}               # Ver empleado
PUT    /empleados/{id}               # Actualizar empleado
DELETE /empleados/{id}               # Eliminar empleado

💰 Nómina
GET    /nominas                      # Listar nóminas
POST   /nominas/generar              # Generar nómina
POST   /nominas/{id}/aprobar         # Aprobar nómina
POST   /nominas/{id}/pagar           # Pagar nómina

⏰ Asistencia
GET    /asistencia                   # Control de asistencia
POST   /asistencia                   # Registrar asistencia

🏖️ Vacaciones
GET    /vacaciones                   # Solicitudes
POST   /vacaciones                   # Nueva solicitud
POST   /vacaciones/{id}/aprobar      # Aprobar solicitud

📝 Contratos
GET    /contratos                    # Listar contratos
POST   /contratos                    # Crear contrato
GET    /contratos/{id}               # Ver contrato

📈 Evaluaciones
GET    /evaluaciones                 # Listar evaluaciones
POST   /evaluaciones                 # Crear evaluación

🎓 Capacitaciones
GET    /capacitaciones               # Listar capacitaciones
POST   /capacitaciones/{id}/inscribir # Inscribir empleado

📊 Reportes
GET    /reportes                     # Centro de reportes
GET    /reportes/exportar            # Exportar datos
```

---

## 🧪 Testing

```bash
# Ejecutar todos los tests
php artisan test

# Tests con coverage
php artisan test --coverage

# Tests específicos
php artisan test --filter=EmpleadoTest

# Tests de feature
php artisan test tests/Feature
```

---

## 📁 Documentación Adicional

La documentación completa se encuentra en la carpeta `/md`:

- 📄 [Resumen Ejecutivo](md/RESUMEN_EJECUTIVO.md)
- 📄 [Estructura Base de Datos](md/ESTRUCTURA_BASE_DATOS.md)
- 📄 [Guía de Desarrollo](md/GUIA_DESARROLLO.md)
- 📄 [Rutas y Endpoints](md/RUTAS_ENDPOINTS.md)
- 📄 [Documentación Técnica](md/TECHNICAL_DOCUMENTATION.md)

---

## 🤝 Contribución

1. Fork el proyecto
2. Crea tu rama de feature (`git checkout -b feature/NuevaCaracteristica`)
3. Commit tus cambios (`git commit -m 'Add: Nueva característica increíble'`)
4. Push a la rama (`git push origin feature/NuevaCaracteristica`)
5. Abre un Pull Request

---

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

---

## 👨‍💻 Autor

Desarrollado con ❤️ para la gestión eficiente de recursos humanos empresariales.

---

<div align="center">

**⭐ Si este proyecto te fue útil, considera darle una estrella ⭐**

![GitHub stars](https://img.shields.io/github/stars/tu-usuario/Sistema-Recursos-Humanos?style=social)

### Tecnologías Utilizadas

![Laravel](https://img.shields.io/badge/-Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/-PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/-MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/-TailwindCSS-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)
![JavaScript](https://img.shields.io/badge/-JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

</div>
