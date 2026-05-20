<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Encargado - Sistema de Tickets UTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/encargado.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark encargado-navbar">
    <div class="container encargado-container">
        <a class="navbar-brand fw-bold" href="#">
            Panel Encargado UTIC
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
    <div id="toastMensaje" class="toast align-items-center text-bg-success border-0 toast-notificacion" role="alert">
        <div class="d-flex">
            <div class="toast-body" id="toastMensajeTexto">
                Acción realizada correctamente.
            </div>

            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<div class="container encargado-container py-4">

    <div class="card welcome-card mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-primary mb-3">Panel de encargado</span>

                    <h2 class="welcome-title mb-2">
                        Bienvenido, {{ session('nombre_completo') }}
                    </h2>

                    <p class="text-muted mb-0">
                        Desde este panel puedes revisar los tickets asignados a tus áreas,
                        atender solicitudes y actualizar el estado de cada ticket.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-blue">
                        📋
                    </div>

                    <div>
                        <p class="text-muted mb-1">Tickets asignados</p>
                        <h3 class="fw-bold mb-0" id="contador-tickets">
                            {{ $tickets->count() }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card h-100 stat-notificaciones">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-yellow notification-bell">
                        🔔
                    </div>

                    <div>
                        <p class="text-muted mb-1">Notificaciones no leídas</p>
                        <h3 class="fw-bold mb-0" id="contador-notificaciones">
                            {{ $notificacionesNoLeidas }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="stat-icon icon-green">
                        🏢
                    </div>

                    <div>
                        <p class="text-muted mb-1">Mis áreas</p>
                        <h3 class="fw-bold mb-0">{{ $usuario->areas->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-4">
            <div class="card panel-card h-100">
                <div class="card-body p-4">
                    <h4 class="section-title mb-3">Mis áreas</h4>

                    @if ($usuario->areas->count() > 0)
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($usuario->areas as $area)
                                <span class="badge bg-primary area-badge">
                                    {{ $area->nombre }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted mb-0">
                            No tienes áreas asignadas.
                        </p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card panel-card h-100 notificaciones-panel">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                        <div>
                            <h4 class="section-title mb-1">
                                🔔 Notificaciones
                            </h4>
                        </div>

                        <button type="button" class="btn btn-outline-primary btn-sm btn-rounded" id="btnActivarSonido">
                            Activar sonido
                        </button>
                    </div>

                    <ul id="lista-notificaciones-tiempo-real" class="list-group notification-list">
                        @if ($notificaciones->count() > 0)
                            @foreach ($notificaciones as $notificacion)
                                @php
                                    $ticketNotificacion = $notificacion->ticket;
                                @endphp

                                <li
                                    id="notificacion-item-{{ $notificacion->id }}"
                                    class="list-group-item notification-item {{ !$notificacion->leido ? 'notification-new' : '' }}"
                                >
                                    @if (!$notificacion->leido)
                                        <span class="badge bg-warning text-dark mb-1">Nuevo</span>
                                    @else
                                        <span class="badge bg-secondary mb-1">Leído</span>
                                    @endif

                                    <div class="fw-bold">
                                        {{ $notificacion->titulo }}
                                    </div>

                                    <div class="text-muted">
                                        {{ $notificacion->mensaje }}
                                    </div>

                                    @if ($ticketNotificacion)
                                        <button
                                            type="button"
                                            class="btn btn-outline-primary btn-sm mt-2 btn-ver-notificacion"
                                            data-notificacion-id="{{ $notificacion->id }}"
                                            data-url="{{ route('encargado.notificacion.leer', $notificacion->id) }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalNotificacion{{ $notificacion->id }}"
                                        >
                                            Ver detalles
                                        </button>
                                    @endif
                                </li>

                                @if ($ticketNotificacion)
                                    <div class="modal fade" id="modalNotificacion{{ $notificacion->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Detalle de notificación - {{ $ticketNotificacion->numero_ticket }}
                                                    </h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <div class="alert alert-primary">
                                                        <strong>{{ $notificacion->titulo }}</strong><br>
                                                        {{ $notificacion->mensaje }}
                                                    </div>

                                                    <h6 class="fw-bold">Información principal</h6>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong>Número:</strong> {{ $ticketNotificacion->numero_ticket }}</p>
                                                            <p><strong>Categoría:</strong> {{ $ticketNotificacion->categoria->nombre }}</p>
                                                            <p><strong>Área:</strong> {{ $ticketNotificacion->categoria->area->nombre ?? 'Sin área' }}</p>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <p>
                                                                <strong>Estado:</strong>
                                                                @if ($ticketNotificacion->estado == 'en_proceso')
                                                                    <span class="badge bg-warning text-dark" data-ticket-estado="{{ $ticketNotificacion->id }}">En proceso</span>
                                                                @elseif ($ticketNotificacion->estado == 'arreglado')
                                                                    <span class="badge bg-primary" data-ticket-estado="{{ $ticketNotificacion->id }}">Arreglado</span>
                                                                @elseif ($ticketNotificacion->estado == 'terminado')
                                                                    <span class="badge bg-success" data-ticket-estado="{{ $ticketNotificacion->id }}">Terminado</span>
                                                                @endif
                                                            </p>

                                                            <p><strong>Fecha:</strong> {{ $ticketNotificacion->created_at->format('d/m/Y H:i') }}</p>
                                                            <p><strong>Actualizado:</strong> {{ $ticketNotificacion->updated_at->format('d/m/Y H:i') }}</p>
                                                        </div>
                                                    </div>

                                                    <hr>

                                                    <h6 class="fw-bold">Solicitante</h6>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong>Nombre:</strong> {{ $ticketNotificacion->persona->nombres }} {{ $ticketNotificacion->persona->apellidos }}</p>
                                                            <p><strong>CI:</strong> {{ $ticketNotificacion->persona->ci }}</p>
                                                            <p><strong>Cargo:</strong> {{ $ticketNotificacion->persona->cargo }}</p>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <p><strong>Correo:</strong> {{ $ticketNotificacion->persona->correo_institucional }}</p>
                                                            <p><strong>Unidad:</strong> {{ $ticketNotificacion->persona->carrera_unidad }}</p>
                                                            <p><strong>Celular:</strong> {{ $ticketNotificacion->persona->celular }}</p>
                                                        </div>
                                                    </div>

                                                    <hr>

                                                    <h6 class="fw-bold">Descripción del problema</h6>

                                                    <p class="text-muted">
                                                        {{ $ticketNotificacion->descripcion }}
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
                                @endif
                            @endforeach
                        @else
                            <li id="sin-notificaciones" class="list-group-item notification-item">
                                No tienes notificaciones.
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <div class="card ticket-table-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                <div>
                    <h4 class="section-title mb-1">Tickets asignados a mis áreas</h4>
                    <p class="section-subtitle mb-0">
                        Revisa y actualiza el estado de los tickets correspondientes a tus áreas.
                    </p>
                </div>
            </div>

            <div class="card filter-card mb-4">
                <div class="card-body p-3">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-bold">Buscar ticket</label>
                            <input
                                type="text"
                                id="filtroTextoTickets"
                                class="form-control"
                                placeholder="Número, solicitante o área"
                            >
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Estado</label>
                            <select id="filtroEstadoTickets" class="form-select">
                                <option value="">Todos</option>
                                <option value="en_proceso">En proceso</option>
                                <option value="arreglado">Arreglado</option>
                                <option value="terminado">Terminado</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">Área</label>
                            <select id="filtroAreaTickets" class="form-select">
                                <option value="">Todas</option>
                                @foreach ($usuario->areas as $area)
                                    <option value="{{ strtolower($area->nombre) }}">
                                        {{ $area->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-1 d-grid">
                            <button type="button" id="btnLimpiarFiltros" class="btn btn-outline-secondary">
                                Limpiar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            @if ($tickets->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Número</th>
                                <th>Solicitante</th>
                                <th>Área</th>
                                <th>Estado / Actualización</th>
                                <th>Fecha</th>
                                <th>Detalle</th>
                            </tr>
                        </thead>

                        <tbody id="tablaTicketsEncargado">
                            @foreach ($tickets as $ticket)
                                <tr
                                    id="fila-ticket-{{ $ticket->id }}"
                                    class="fila-ticket"
                                    data-numero="{{ strtolower($ticket->numero_ticket) }}"
                                    data-solicitante="{{ strtolower($ticket->persona->nombres . ' ' . $ticket->persona->apellidos) }}"
                                    data-area="{{ strtolower($ticket->categoria->area->nombre ?? 'Sin área') }}"
                                    data-estado="{{ $ticket->estado }}"
                                >
                                    <td>
                                        <strong>{{ $ticket->numero_ticket }}</strong>
                                    </td>

                                    <td>
                                        {{ $ticket->persona->nombres }} {{ $ticket->persona->apellidos }}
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

                                        <form method="POST" action="{{ route('encargado.ticket.estado', $ticket->id) }}" class="form-actualizar-estado">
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
                                            data-bs-target="#modalTicket{{ $ticket->id }}"
                                        >
                                            Ver detalle
                                        </button>

                                        <div
                                            class="contenedor-archivar-ticket {{ $ticket->estado == 'terminado' ? '' : 'd-none' }}"
                                            data-archivar-ticket="{{ $ticket->id }}"
                                        >
                                            <form method="POST" action="{{ route('encargado.ticket.archivar', $ticket->id) }}" class="form-archivar-ticket mt-1">
                                                @csrf

                                                <button type="submit" class="btn btn-outline-danger btn-sm btn-rounded">
                                                    Archivar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <div class="modal fade" id="modalTicket{{ $ticket->id }}" tabindex="-1" aria-hidden="true">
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
                                                                <span class="badge bg-warning text-dark" data-ticket-estado="{{ $ticket->id }}">En proceso</span>
                                                            @elseif ($ticket->estado == 'arreglado')
                                                                <span class="badge bg-primary" data-ticket-estado="{{ $ticket->id }}">Arreglado</span>
                                                            @elseif ($ticket->estado == 'terminado')
                                                                <span class="badge bg-success" data-ticket-estado="{{ $ticket->id }}">Terminado</span>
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

                    <div id="mensajeSinTickets" class="alert alert-info d-none">
                        No se encontraron tickets con los filtros seleccionados.
                    </div>
                </div>
            @else
                <div class="alert alert-info mb-0">
                    No hay tickets asignados a tus áreas.
                </div>
            @endif
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/centrifuge@5/dist/centrifuge.js"></script>

<script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    let sonidoActivado = false;
    let audioContext = null;

    function activarSonidoNotificacion() {
        try {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
            sonidoActivado = true;

            mostrarToast('Sonido de notificaciones activado.', 'success');

            const boton = document.getElementById('btnActivarSonido');

            if (boton) {
                boton.innerText = 'Sonido activado';
                boton.classList.remove('btn-outline-primary');
                boton.classList.add('btn-primary');
            }
        } catch (error) {
            mostrarToast('No se pudo activar el sonido en este navegador.', 'danger');
        }
    }

    function reproducirSonidoNotificacion() {
        if (!sonidoActivado || !audioContext) {
            return;
        }

        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();

        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(880, audioContext.currentTime);

        gainNode.gain.setValueAtTime(0.18, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.001, audioContext.currentTime + 0.45);

        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);

        oscillator.start();
        oscillator.stop(audioContext.currentTime + 0.45);
    }

    const btnActivarSonido = document.getElementById('btnActivarSonido');

    if (btnActivarSonido) {
        btnActivarSonido.addEventListener('click', activarSonidoNotificacion);
    }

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

        const toast = new bootstrap.Toast(toastElemento, {
            delay: 4500
        });

        toast.show();
    }

    const usuarioId = "{{ session('usuario_id') }}";

    console.log("Usuario conectado:", usuarioId);

    const centrifuge = new Centrifuge("ws://127.0.0.1:8001/connection/websocket");

    centrifuge.on('connected', function(ctx) {
        console.log("Conectado a Centrifugo", ctx);
    });

    centrifuge.on('disconnected', function(ctx) {
        console.log("Desconectado de Centrifugo", ctx);
    });

    centrifuge.on('error', function(ctx) {
        console.error("Error Centrifugo:", ctx);
    });

    const sub = centrifuge.newSubscription("notificaciones_" + usuarioId);

    sub.on('subscribing', function(ctx) {
        console.log("Intentando suscribirse:", ctx);
    });

    sub.on('subscribed', function(ctx) {
        console.log("Suscrito al canal:", "notificaciones_" + usuarioId, ctx);
    });

    sub.on('unsubscribed', function(ctx) {
        console.log("Desuscrito del canal:", ctx);
    });

    sub.on('error', function(ctx) {
        console.error("Error en suscripción:", ctx);
    });

    sub.on('publication', function(ctx) {
        const data = ctx.data;

        console.log("Notificación recibida:", data);

        reproducirSonidoNotificacion();

        mostrarToast('Nuevo ticket recibido: ' + data.numero_ticket, 'warning');

        const contenedor = document.getElementById('lista-notificaciones-tiempo-real');
        const mensajeVacio = document.getElementById('sin-notificaciones');
        const contador = document.getElementById('contador-notificaciones');

        if (mensajeVacio) {
            mensajeVacio.remove();
        }

        if (contador) {
            let total = parseInt(contador.innerText);
            contador.innerText = total + 1;
        }

        if (contenedor) {
            const item = document.createElement('li');

            item.className = 'list-group-item notification-item notification-new notification-live';

            item.innerHTML = `
                <span class="badge bg-warning text-dark mb-1">Nuevo</span>

                <div class="fw-bold">
                    ${data.titulo}
                </div>

                <div class="text-muted">
                    ${data.mensaje}
                </div>

                <div class="mt-2">
                    <strong>Ticket:</strong> ${data.numero_ticket}<br>
                    <strong>Categoría:</strong> ${data.categoria}<br>
                    <strong>Área:</strong> ${data.area}
                </div>

                <div class="alert alert-info mt-2 mb-0">
                    Actualiza la página para ver este ticket en la tabla y abrir su detalle completo.
                </div>
            `;

            contenedor.prepend(item);
        }
    });

    document.querySelectorAll('.btn-ver-notificacion').forEach(boton => {
        boton.addEventListener('click', async function () {
            const notificacionId = this.getAttribute('data-notificacion-id');
            const url = this.getAttribute('data-url');
            const item = document.getElementById('notificacion-item-' + notificacionId);
            const contador = document.getElementById('contador-notificaciones');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    if (item) {
                        item.remove();
                    }

                    if (contador) {
                        let total = parseInt(contador.innerText);

                        if (total > 0) {
                            contador.innerText = total - 1;
                        }
                    }

                    const lista = document.getElementById('lista-notificaciones-tiempo-real');

                    if (lista && lista.children.length === 0) {
                        const sinNotificaciones = document.createElement('li');
                        sinNotificaciones.id = 'sin-notificaciones';
                        sinNotificaciones.className = 'list-group-item notification-item';
                        sinNotificaciones.innerText = 'No tienes notificaciones.';
                        lista.appendChild(sinNotificaciones);
                    }
                }
            } catch (error) {
                console.error('Error al marcar notificación como leída:', error);
            }
        });
    });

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

                    const fila = document.getElementById('fila-ticket-' + data.ticket_id);

                    if (fila) {
                        fila.setAttribute('data-estado', data.estado);
                    }

                    aplicarFiltrosTickets();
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

                    actualizarContadorTickets();
                    aplicarFiltrosTickets();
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

    const filtroTextoTickets = document.getElementById('filtroTextoTickets');
    const filtroEstadoTickets = document.getElementById('filtroEstadoTickets');
    const filtroAreaTickets = document.getElementById('filtroAreaTickets');
    const btnLimpiarFiltros = document.getElementById('btnLimpiarFiltros');
    const mensajeSinTickets = document.getElementById('mensajeSinTickets');

    function aplicarFiltrosTickets() {
        const texto = filtroTextoTickets ? filtroTextoTickets.value.toLowerCase().trim() : '';
        const estado = filtroEstadoTickets ? filtroEstadoTickets.value : '';
        const area = filtroAreaTickets ? filtroAreaTickets.value : '';

        const filas = document.querySelectorAll('.fila-ticket');
        let visibles = 0;

        filas.forEach(fila => {
            const numeroFila = fila.getAttribute('data-numero') || '';
            const solicitanteFila = fila.getAttribute('data-solicitante') || '';
            const areaFila = fila.getAttribute('data-area') || '';
            const estadoFila = fila.getAttribute('data-estado') || '';

            const coincideTexto =
                numeroFila.includes(texto) ||
                solicitanteFila.includes(texto) ||
                areaFila.includes(texto);

            const coincideEstado = estado === '' || estadoFila === estado;
            const coincideArea = area === '' || areaFila === area;

            if (coincideTexto && coincideEstado && coincideArea) {
                fila.style.display = '';
                visibles++;
            } else {
                fila.style.display = 'none';
            }
        });

        if (mensajeSinTickets) {
            if (visibles === 0 && filas.length > 0) {
                mensajeSinTickets.classList.remove('d-none');
            } else {
                mensajeSinTickets.classList.add('d-none');
            }
        }
    }

    function actualizarContadorTickets() {
        const contador = document.getElementById('contador-tickets');

        if (contador) {
            const filas = document.querySelectorAll('.fila-ticket');
            contador.innerText = filas.length;
        }
    }

    if (filtroTextoTickets) {
        filtroTextoTickets.addEventListener('keyup', aplicarFiltrosTickets);
    }

    if (filtroEstadoTickets) {
        filtroEstadoTickets.addEventListener('change', aplicarFiltrosTickets);
    }

    if (filtroAreaTickets) {
        filtroAreaTickets.addEventListener('change', aplicarFiltrosTickets);
    }

    if (btnLimpiarFiltros) {
        btnLimpiarFiltros.addEventListener('click', function () {
            filtroTextoTickets.value = '';
            filtroEstadoTickets.value = '';
            filtroAreaTickets.value = '';

            aplicarFiltrosTickets();
        });
    }

    sub.subscribe();
    centrifuge.connect();
</script>

</body>
</html>