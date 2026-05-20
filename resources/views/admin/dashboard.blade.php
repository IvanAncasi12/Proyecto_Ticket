<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador - Sistema de Tickets UTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark admin-navbar">
    <div class="container admin-container">
        <a class="navbar-brand fw-bold" href="#">
            Panel Administrador UTIC
        </a>

        <form method="POST" action="{{ route('logout') }}" class="d-flex">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Cerrar sesión
            </button>
        </form>
    </div>
</nav>

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000">
    <div id="toastMensaje" class="toast align-items-center text-bg-success border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMensajeTexto">
                Acción realizada correctamente.
            </div>

            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<div class="container admin-container py-4">

    <div class="card welcome-card mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-primary mb-3">Panel de administración</span>

                    <h2 class="welcome-title mb-2">
                        Bienvenido, {{ session('nombre_completo') }}
                    </h2>

                    <p class="text-muted mb-0">
                        Desde este panel puedes supervisar todos los tickets, filtrar solicitudes,
                        revisar detalles y actualizar estados del sistema.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-blue">
                        📋
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total</p>
                        <h4 class="fw-bold mb-0">{{ $totalTickets }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-yellow">
                        ⏳
                    </div>

                    <div>
                        <p class="text-muted mb-1">En proceso</p>
                        <h4 class="fw-bold mb-0">{{ $ticketsProceso }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-blue">
                        🛠️
                    </div>

                    <div>
                        <p class="text-muted mb-1">Arreglados</p>
                        <h4 class="fw-bold mb-0">{{ $ticketsArreglados }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-green">
                        ✅
                    </div>

                    <div>
                        <p class="text-muted mb-1">Terminados</p>
                        <h4 class="fw-bold mb-0">{{ $ticketsTerminados }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-purple">
                        👥
                    </div>

                    <div>
                        <p class="text-muted mb-1">Usuarios</p>
                        <h4 class="fw-bold mb-0">{{ $totalUsuarios }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-cyan">
                        🏢
                    </div>

                    <div>
                        <p class="text-muted mb-1">Áreas</p>
                        <h4 class="fw-bold mb-0">{{ $totalAreas }}</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card filter-card mb-4">
        <div class="card-body p-4">
            <h4 class="section-title mb-3">Filtros de búsqueda</h4>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label fw-bold">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="">Todos</option>

                        <option value="en_proceso" {{ request('estado') == 'en_proceso' ? 'selected' : '' }}>
                            En proceso
                        </option>

                        <option value="arreglado" {{ request('estado') == 'arreglado' ? 'selected' : '' }}>
                            Arreglado
                        </option>

                        <option value="terminado" {{ request('estado') == 'terminado' ? 'selected' : '' }}>
                            Terminado
                        </option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">Área</label>
                    <select name="area_id" class="form-select">
                        <option value="">Todas</option>

                        @foreach ($areas as $area)
                            <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>
                                {{ $area->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">Buscar</label>
                    <input
                        type="text"
                        name="buscar"
                        value="{{ request('buscar') }}"
                        class="form-control"
                        placeholder="Nro ticket, CI, correo o nombre"
                    >
                </div>

                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary btn-rounded">
                        Filtrar
                    </button>
                </div>

                <div class="col-md-12">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm btn-rounded">
                        Limpiar filtros
                    </a>
                </div>

            </form>
        </div>
    </div>

    <div class="card ticket-table-card">
        <div class="card-body p-4">
            <h4 class="section-title mb-1">Todos los tickets</h4>
            <p class="section-subtitle mb-3">
                Lista general de tickets registrados en el sistema.
            </p>

            @if ($tickets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Solicitante</th>
                                <th>CI</th>
                                <th>Área</th>
                                <th>Estado / Actualización</th>
                                <th>Fecha</th>
                                <th>Detalle</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($tickets as $ticket)
                                <tr id="fila-ticket-{{ $ticket->id }}">
                                    <td>
                                        <strong>{{ $ticket->numero_ticket }}</strong>
                                    </td>

                                    <td>
                                        {{ $ticket->persona->nombres }} {{ $ticket->persona->apellidos }}
                                    </td>

                                    <td>
                                        {{ $ticket->persona->ci }}
                                    </td>

                                    <td>
                                        {{ $ticket->categoria->area->nombre ?? 'Sin área' }}
                                    </td>

                                    <td>
                                        <div class="mb-2">
                                            @if ($ticket->estado == 'en_proceso')
                                                <span class="badge bg-warning text-dark" data-ticket-estado="{{ $ticket->id }}">
                                                    En proceso
                                                </span>
                                            @elseif ($ticket->estado == 'arreglado')
                                                <span class="badge bg-primary" data-ticket-estado="{{ $ticket->id }}">
                                                    Arreglado
                                                </span>
                                            @elseif ($ticket->estado == 'terminado')
                                                <span class="badge bg-success" data-ticket-estado="{{ $ticket->id }}">
                                                    Terminado
                                                </span>
                                            @endif
                                        </div>

                                        <form method="POST" action="{{ route('admin.ticket.estado', $ticket->id) }}" class="form-actualizar-estado">
                                            @csrf

                                            <div class="d-flex gap-2">
                                                <select name="estado" class="form-select form-select-sm" required>
                                                    <option value="en_proceso" {{ $ticket->estado == 'en_proceso' ? 'selected' : '' }}>
                                                        En proceso
                                                    </option>

                                                    <option value="arreglado" {{ $ticket->estado == 'arreglado' ? 'selected' : '' }}>
                                                        Arreglado
                                                    </option>

                                                    <option value="terminado" {{ $ticket->estado == 'terminado' ? 'selected' : '' }}>
                                                        Terminado
                                                    </option>
                                                </select>

                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Actualizar
                                                </button>
                                            </div>
                                        </form>
                                    </td>

                                    <td>
                                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm btn-rounded mb-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalTicketAdmin{{ $ticket->id }}"
                                        >
                                            Ver detalle
                                        </button>

                                        <div
                                            class="contenedor-archivar-ticket {{ $ticket->estado == 'terminado' ? '' : 'd-none' }}"
                                            data-archivar-ticket="{{ $ticket->id }}"
                                        >
                                            <form method="POST" action="{{ route('admin.ticket.archivar', $ticket->id) }}" class="form-archivar-ticket mt-1">
                                                @csrf

                                                <button type="submit" class="btn btn-outline-danger btn-sm btn-rounded">
                                                    Archivar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalTicketAdmin{{ $ticket->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Detalle del ticket {{ $ticket->numero_ticket }}
                                                </h5>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>

                                            <div class="modal-body">

                                                <h6 class="fw-bold">Información del ticket</h6>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>Número:</strong> {{ $ticket->numero_ticket }}</p>
                                                        <p><strong>Categoría:</strong> {{ $ticket->categoria->nombre }}</p>
                                                        <p><strong>Área:</strong> {{ $ticket->categoria->area->nombre ?? 'Sin área' }}</p>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <p>
                                                            <strong>Estado actual:</strong>

                                                            @if ($ticket->estado == 'en_proceso')
                                                                <span class="badge bg-warning text-dark" data-ticket-estado="{{ $ticket->id }}">
                                                                    En proceso
                                                                </span>
                                                            @elseif ($ticket->estado == 'arreglado')
                                                                <span class="badge bg-primary" data-ticket-estado="{{ $ticket->id }}">
                                                                    Arreglado
                                                                </span>
                                                            @elseif ($ticket->estado == 'terminado')
                                                                <span class="badge bg-success" data-ticket-estado="{{ $ticket->id }}">
                                                                    Terminado
                                                                </span>
                                                            @endif
                                                        </p>

                                                        <p><strong>Fecha:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                                                        <p><strong>Actualizado:</strong> {{ $ticket->updated_at->format('d/m/Y H:i') }}</p>
                                                    </div>
                                                </div>

                                                <hr>

                                                <h6 class="fw-bold">Datos del solicitante</h6>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p><strong>Nombre:</strong> {{ $ticket->persona->nombres }} {{ $ticket->persona->apellidos }}</p>
                                                        <p><strong>CI:</strong> {{ $ticket->persona->ci }}</p>
                                                        <p><strong>Cargo:</strong> {{ $ticket->persona->cargo }}</p>
                                                    </div>

                                                    <div class="col-md-6">
                                                        <p><strong>Correo:</strong> {{ $ticket->persona->correo_institucional }}</p>
                                                        <p><strong>Unidad:</strong> {{ $ticket->persona->carrera_unidad }}</p>
                                                        <p><strong>Celular:</strong> {{ $ticket->persona->celular }}</p>
                                                    </div>
                                                </div>

                                                <hr>

                                                <h6 class="fw-bold">Descripción del problema</h6>

                                                <p class="text-muted">
                                                    {{ $ticket->descripcion }}
                                                </p>

                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-rounded" data-bs-dismiss="modal">
                                                    Cerrar
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    No hay tickets registrados.
                </div>
            @endif
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    function mostrarToast(mensaje, tipo = 'success') {
        const toastElemento = document.getElementById('toastMensaje');
        const toastTexto = document.getElementById('toastMensajeTexto');

        toastTexto.innerText = mensaje;

        toastElemento.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-warning');

        if (tipo === 'success') {
            toastElemento.classList.add('text-bg-success');
        } else if (tipo === 'danger') {
            toastElemento.classList.add('text-bg-danger');
        } else {
            toastElemento.classList.add('text-bg-warning');
        }

        const toast = new bootstrap.Toast(toastElemento);
        toast.show();
    }

    document.querySelectorAll('.form-actualizar-estado').forEach(formulario => {
        formulario.addEventListener('submit', async function (event) {
            event.preventDefault();

            const boton = formulario.querySelector('button[type="submit"]');
            const textoOriginal = boton.innerText;
            const formData = new FormData(formulario);

            boton.disabled = true;
            boton.innerText = 'Actualizando...';

            try {
                const response = await fetch(formulario.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    mostrarToast(data.message, 'success');

                    actualizarBadgesEstado(data.ticket_id, data.estado, data.estado_texto);
                    actualizarBotonArchivar(data.ticket_id, data.estado);
                } else {
                    mostrarToast(data.message || 'No se pudo actualizar el estado.', 'danger');
                }
            } catch (error) {
                mostrarToast('Ocurrió un error al actualizar el estado.', 'danger');
            }

            boton.disabled = false;
            boton.innerText = textoOriginal;
        });
    });

    document.querySelectorAll('.form-archivar-ticket').forEach(formulario => {
        formulario.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (!confirm('¿Seguro que quieres archivar este ticket? Ya no aparecerá en la lista principal.')) {
                return;
            }

            const boton = formulario.querySelector('button[type="submit"]');
            const textoOriginal = boton.innerText;
            const formData = new FormData(formulario);

            boton.disabled = true;
            boton.innerText = 'Archivando...';

            try {
                const response = await fetch(formulario.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    mostrarToast(data.message, 'success');

                    const fila = document.getElementById('fila-ticket-' + data.ticket_id);

                    if (fila) {
                        fila.remove();
                    }
                } else {
                    mostrarToast(data.message || 'No se pudo archivar el ticket.', 'danger');
                }
            } catch (error) {
                mostrarToast('Ocurrió un error al archivar el ticket.', 'danger');
            }

            boton.disabled = false;
            boton.innerText = textoOriginal;
        });
    });

    function actualizarBadgesEstado(ticketId, estado, estadoTexto) {
        const badges = document.querySelectorAll(`[data-ticket-estado="${ticketId}"]`);

        badges.forEach(badge => {
            badge.innerText = estadoTexto;

            badge.classList.remove(
                'bg-warning',
                'text-dark',
                'bg-primary',
                'bg-success'
            );

            if (estado === 'en_proceso') {
                badge.classList.add('bg-warning', 'text-dark');
            } else if (estado === 'arreglado') {
                badge.classList.add('bg-primary');
            } else if (estado === 'terminado') {
                badge.classList.add('bg-success');
            }
        });
    }

    function actualizarBotonArchivar(ticketId, estado) {
        const contenedor = document.querySelector(`[data-archivar-ticket="${ticketId}"]`);

        if (!contenedor) {
            return;
        }

        if (estado === 'terminado') {
            contenedor.classList.remove('d-none');
        } else {
            contenedor.classList.add('d-none');
        }
    }
</script>

</body>
</html>