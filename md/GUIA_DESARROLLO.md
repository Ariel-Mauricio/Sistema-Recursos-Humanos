# 🛠️ Guía de Desarrollo - Extender el Sistema RRHH

## 📚 Tabla de Contenidos

1. [Arquitectura General](#arquitectura-general)
2. [Agregar un Nuevo Módulo (8 pasos)](#agregar-un-nuevo-módulo)
3. [Trabajar con Modelos](#trabajar-con-modelos)
4. [Crear Controladores](#crear-controladores)
5. [Diseñar Vistas](#diseñar-vistas)
6. [Implementar Permisos](#implementar-permisos)
7. [Escribir Validaciones](#escribir-validaciones)
8. [Crear Servicios](#crear-servicios)

---

## Arquitectura General

### Estructura MVC + Services

```
app/
├── Models/              # Datos y lógica de BD
├── Http/
│   ├── Controllers/     # Orquestación de requests
│   └── Requests/        # Validación de formularios
├── Services/            # Lógica de negocio compleja
├── Traits/              # Código reutilizable
└── Exceptions/          # Excepciones personalizadas

resources/views/         # Templates Blade
routes/
├── web.php              # Rutas autenticadas
└── auth.php             # Rutas de autenticación
```

### Flujo de Datos

```
Usuario → Formulario HTML → POST/PUT Request → Route → Controller
→ FormRequest Validation → Service (lógica) → Model → Database
→ Response/Redirect → View (Blade Template) → Usuario ve resultado
```

---

## Agregar un Nuevo Módulo

### Paso 1: Crear el Modelo

```bash
php artisan make:model NuevoModelo -m
```

```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class NuevoModelo extends Model
{
    use HasRoles;

    protected $table = 'nuevo_modulos';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'empleado_id',
        'estado'
    ];

    // Relaciones
    public function empleado()
    {
        return $this->belongsTo(Empleado::class);
    }

    // Scopes
    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}
```

### Paso 2: Crear la Migración

```php
<?php
return new class extends Migration {
    public function up(): void {
        Schema::create('nuevo_modulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('empleados')->cascadeOnDelete();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
            $table->index('empleado_id');
            $table->index('estado');
        });
    }

    public function down(): void {
        Schema::dropIfExists('nuevo_modulos');
    }
};
```

### Paso 3: Crear el Controlador

```bash
php artisan make:controller NuevoModuloController -r
```

```php
<?php
namespace App\Http\Controllers;

use App\Models\NuevoModulo;
use App\Models\Empleado;
use Illuminate\Http\Request;

class NuevoModuloController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:nuevo_modulo.ver')->only(['index', 'show']);
        $this->middleware('permission:nuevo_modulo.crear')->only(['create', 'store']);
        $this->middleware('permission:nuevo_modulo.editar')->only(['edit', 'update']);
        $this->middleware('permission:nuevo_modulo.eliminar')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $query = NuevoModulo::query();

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        $modulos = $query->paginate(15);
        return view('nuevo_modulo.index', compact('modulos'));
    }

    public function create()
    {
        $empleados = Empleado::where('estado', 'activo')->get();
        return view('nuevo_modulo.create', compact('empleados'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'empleado_id' => 'required|exists:empleados,id',
            'estado' => 'in:activo,inactivo'
        ]);

        NuevoModulo::create($validated);

        return redirect('/nuevo_modulo')
            ->with('success', 'Registro creado exitosamente');
    }

    public function show(NuevoModulo $modulo)
    {
        return view('nuevo_modulo.show', compact('modulo'));
    }

    public function edit(NuevoModulo $modulo)
    {
        $empleados = Empleado::where('estado', 'activo')->get();
        return view('nuevo_modulo.edit', compact('modulo', 'empleados'));
    }

    public function update(Request $request, NuevoModulo $modulo)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'empleado_id' => 'required|exists:empleados,id',
            'estado' => 'in:activo,inactivo'
        ]);

        $modulo->update($validated);

        return redirect("/nuevo_modulo/{$modulo->id}")
            ->with('success', 'Registro actualizado exitosamente');
    }

    public function destroy(NuevoModelo $modulo)
    {
        $modulo->delete();

        return redirect('/nuevo_modulo')
            ->with('success', 'Registro eliminado exitosamente');
    }
}
```

### Paso 4: Crear las Rutas

```php
// routes/web.php
Route::group(['middleware' => ['auth', 'verified']], function () {
    Route::resource('nuevo_modulo', NuevoModuloController::class);
});
```

### Paso 5: Crear Permisos

```php
// database/seeders/PermissionSeeder.php
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

Permission::firstOrCreate(['name' => 'nuevo_modulo.ver']);
Permission::firstOrCreate(['name' => 'nuevo_modulo.crear']);
Permission::firstOrCreate(['name' => 'nuevo_modulo.editar']);
Permission::firstOrCreate(['name' => 'nuevo_modulo.eliminar']);

$adminRole = Role::findByName('Super Admin');
$adminRole->givePermissionTo(['nuevo_modulo.ver', 'nuevo_modulo.crear', 'nuevo_modulo.editar', 'nuevo_modulo.eliminar']);

// php artisan db:seed --class=PermissionSeeder
```

### Paso 6: Crear Vistas

**resources/views/nuevo_modulo/index.blade.php**

```blade
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-8">
            <h1>Nuevo Módulo</h1>
        </div>
        <div class="col-md-4 text-end">
            @can('nuevo_modulo.crear')
            <a href="/nuevo_modulo/create" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nuevo
            </a>
            @endcan
        </div>
    </div>

    @if($message = session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Empleado</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($modulos as $item)
                    <tr>
                        <td>{{ $item->nombre }}</td>
                        <td>{{ $item->empleado->nombre }}</td>
                        <td>
                            <span class="badge bg-{{ $item->estado === 'activo' ? 'success' : 'danger' }}">
                                {{ ucfirst($item->estado) }}
                            </span>
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="/nuevo_modulo/{{ $item->id }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('nuevo_modulo.editar')
                            <a href="/nuevo_modulo/{{ $item->id }}/edit" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('nuevo_modulo.eliminar')
                            <form action="/nuevo_modulo/{{ $item->id }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No hay registros</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{ $modulos->links() }}
</div>
@endsection
```

### Paso 7: Ejecutar Migraciones

```bash
php artisan migrate
php artisan db:seed --class=PermissionSeeder
```

### Paso 8: Verificar en Menú/Navegación

Agregar link en: `resources/views/layouts/sidebar.blade.php` (si existe)

---

## Trabajar con Modelos

### Definir Relaciones

```php
// Uno a Muchos
public function registros()
{
    return $this->hasMany(Registro::class);
}

// Muchos a Uno
public function empleado()
{
    return $this->belongsTo(Empleado::class);
}

// Muchos a Muchos
public function capacitaciones()
{
    return $this->belongsToMany(Capacitacion::class)
                ->withTimestamps()
                ->withPivot('asistencia', 'calificacion');
}
```

### Scopes (Filtros Reutilizables)

```php
public function scopeActivos($query)
{
    return $query->where('estado', 'activo');
}

// Uso
$empleados = Empleado::activos()->get();
```

### Casting de Atributos

```php
protected $casts = [
    'fecha_nacimiento' => 'date',
    'salario_base' => 'decimal:2',
    'created_at' => 'datetime',
    'datos_json' => 'array',
];
```

---

## Crear Controladores

### Patrón CRUD Estándar

```php
public function __construct()
{
    $this->middleware('permission:modulo.ver')->only(['index', 'show']);
}

public function index(Request $request)
{
    $query = Modelo::query();
    if ($request->filled('buscar')) {
        $query->where('nombre', 'like', '%' . $request->buscar . '%');
    }
    $registros = $query->paginate(15);
    return view('modulo.index', compact('registros'));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'nombre' => 'required|string|max:255',
    ]);
    Modelo::create($validated);
    return redirect('/modulo')->with('success', 'Creado exitosamente');
}
```

---

## Diseñar Vistas

### Estructura Blade Estándar

```blade
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col">
            <h1>Título</h1>
        </div>
        <div class="col text-end">
            @can('modulo.crear')
            <a href="/modulo/create" class="btn btn-primary">Nuevo</a>
            @endcan
        </div>
    </div>

    @if($message = session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card">
        <!-- Contenido -->
    </div>
</div>
@endsection
```

---

## Implementar Permisos

### En Controlador

```php
public function __construct()
{
    $this->middleware('permission:modulo.ver')->only(['index', 'show']);
    $this->middleware('permission:modulo.crear')->only(['create', 'store']);
}
```

### En Vista

```blade
@can('modulo.ver')
    <!-- Contenido visible -->
@endcan

@cannot('modulo.editar')
    <!-- Contenido oculto -->
@endcannot
```

---

## Escribir Validaciones

### Form Request (Recomendado)

```bash
php artisan make:request NuevoModuloRequest
```

```php
public function rules(): array
{
    return [
        'nombre' => 'required|string|max:255|unique:nuevo_modulos',
        'email' => 'required|email',
        'fecha' => 'required|date|after:today',
    ];
}

public function messages(): array
{
    return [
        'nombre.required' => 'El nombre es obligatorio',
        'email.email' => 'El email debe ser válido',
    ];
}
```

---

## Crear Servicios

### Servicio para Lógica Compleja

```php
namespace App\Services;

class NuevoModuloService
{
    public function crearConValidaciones(array $datos)
    {
        // Lógica compleja
        return NuevoModulo::create($datos);
    }

    public function generarReporte($filtros = [])
    {
        $query = NuevoModulo::query();
        if (isset($filtros['mes'])) {
            $query->whereMonth('created_at', $filtros['mes']);
        }
        return $query->get();
    }
}

// Usar en controlador
public function __construct(private NuevoModuloService $service) {}

public function store(Request $request)
{
    $modulo = $this->service->crearConValidaciones($request->validated());
    return redirect()->with('success', 'Creado');
}
```

---

## Checklist para Nuevo Módulo

- [ ] Crear migración
- [ ] Crear modelo
- [ ] Definir relaciones
- [ ] Crear controlador
- [ ] Crear rutas
- [ ] Crear permisos
- [ ] Crear vistas (index, create, edit, show)
- [ ] Agregar validaciones
- [ ] Probar CRUD completo
- [ ] Verificar permisos
- [ ] Agregar a menú
- [ ] Documentar

---

**Última Actualización**: Enero 2025  
**Versión**: 1.0  
**Estado**: ✅ Documentación Completa
