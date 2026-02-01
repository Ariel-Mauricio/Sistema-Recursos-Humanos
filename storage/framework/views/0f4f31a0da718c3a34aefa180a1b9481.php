

<?php $__env->startSection('title', 'Calendario'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <div>
        <h1>Calendario de Eventos</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active">Calendario</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Leyenda -->
<div class="row g-3 mb-4">
    <div class="col-auto">
        <span class="badge" style="background: #8b5cf6;">🎂 Cumpleaños</span>
    </div>
    <div class="col-auto">
        <span class="badge" style="background: #3b82f6;">🎉 Aniversarios</span>
    </div>
    <div class="col-auto">
        <span class="badge" style="background: #f59e0b;">📄 Contratos por vencer</span>
    </div>
    <div class="col-auto">
        <span class="badge" style="background: #06b6d4;">🏖️ Vacaciones</span>
    </div>
    <div class="col-auto">
        <span class="badge" style="background: #10b981;">📚 Capacitaciones</span>
    </div>
    <div class="col-auto">
        <span class="badge" style="background: #ec4899;">⭐ Evaluaciones</span>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div id="calendario"></div>
    </div>
</div>

<!-- Modal de Evento -->
<div class="modal fade" id="eventoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="eventoModalTitle">Detalle del Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="eventoModalBody">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                <a href="#" id="eventoModalLink" class="btn btn-primary">Ver Detalle</a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css' rel='stylesheet' />
<style>
    #calendario {
        min-height: 700px;
    }
    .fc {
        font-family: 'Inter', sans-serif;
    }
    .fc .fc-toolbar-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--text-primary);
    }
    .fc .fc-button {
        background: var(--accent);
        border-color: var(--accent);
        font-weight: 500;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 8px;
    }
    .fc .fc-button:hover {
        background: var(--accent-hover);
        border-color: var(--accent-hover);
    }
    .fc .fc-button-primary:not(:disabled).fc-button-active,
    .fc .fc-button-primary:not(:disabled):active {
        background: var(--accent-hover);
        border-color: var(--accent-hover);
    }
    .fc .fc-daygrid-day {
        background: var(--bg-card);
    }
    .fc .fc-daygrid-day:hover {
        background: var(--bg-card-hover);
    }
    .fc .fc-daygrid-day-number {
        color: var(--text-primary);
        font-weight: 500;
    }
    .fc .fc-col-header-cell-cushion {
        color: var(--text-secondary);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 11px;
    }
    .fc .fc-event {
        border-radius: 6px;
        padding: 2px 6px;
        font-size: 11px;
        font-weight: 500;
        cursor: pointer;
        border: none;
    }
    .fc .fc-daygrid-event-dot {
        display: none;
    }
    .fc-theme-standard .fc-scrollgrid,
    .fc-theme-standard td,
    .fc-theme-standard th {
        border-color: var(--border-color);
    }
    .fc .fc-day-today {
        background: var(--accent-soft) !important;
    }
    .fc .fc-day-other .fc-daygrid-day-number {
        color: var(--text-muted);
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales/es.global.min.js'></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendario');
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,dayGridWeek,listMonth'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            list: 'Lista'
        },
        events: '<?php echo e(route("calendario.eventos")); ?>',
        eventClick: function(info) {
            var event = info.event;
            var props = event.extendedProps;
            
            document.getElementById('eventoModalTitle').textContent = event.title;
            
            var body = '<div class="text-center mb-3">';
            body += '<div class="d-inline-block p-3 rounded-circle mb-3" style="background:' + event.backgroundColor + '20;">';
            body += '<i class="bi bi-calendar-event" style="font-size: 2rem; color:' + event.backgroundColor + ';"></i>';
            body += '</div></div>';
            body += '<p class="mb-2"><strong>Fecha:</strong> ' + event.start.toLocaleDateString('es-ES', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) + '</p>';
            body += '<p class="mb-2"><strong>Tipo:</strong> ' + props.type.charAt(0).toUpperCase() + props.type.slice(1) + '</p>';
            
            document.getElementById('eventoModalBody').innerHTML = body;
            
            // Link según tipo
            var link = '#';
            if (props.type === 'cumpleanos' || props.type === 'aniversario') {
                link = '/empleados/' + props.empleado_id;
            } else if (props.type === 'contrato') {
                link = '/contratos/' + props.contrato_id;
            } else if (props.type === 'vacaciones') {
                link = '/vacaciones/' + props.vacacion_id;
            } else if (props.type === 'capacitacion') {
                link = '/capacitaciones/' + props.capacitacion_id;
            } else if (props.type === 'evaluacion') {
                link = '/evaluaciones/' + props.evaluacion_id;
            }
            document.getElementById('eventoModalLink').href = link;
            
            var modal = new bootstrap.Modal(document.getElementById('eventoModal'));
            modal.show();
        },
        dayMaxEvents: 3,
        moreLinkText: function(num) {
            return '+' + num + ' más';
        }
    });
    
    calendar.render();
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\sistema recursos humanos\resources\views/calendario/index.blade.php ENDPATH**/ ?>