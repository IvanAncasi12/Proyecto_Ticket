<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Abrir ticket nuevo - Sistema de Tickets UTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/tickets.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark ticket-navbar">
    <div class="container ticket-container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            Sistema de Tickets UTIC
        </a>

        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                Volver al inicio
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">
                    Cerrar sesión
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container ticket-container py-4">

    <div class="card page-card mb-4">
        <div class="card-body p-4 p-md-5">
            <span class="badge bg-primary mb-3">Nueva solicitud</span>

            <h2 class="fw-bold mb-2">Abrir ticket nuevo</h2>

            <p class="text-muted mb-0">
                Verifica tus datos, selecciona el tipo de ayuda y describe el problema para enviar tu solicitud.
            </p>
        </div>
    </div>

    @if (session('success'))
        @php
            $mensajeSuccess = session('success');
            preg_match('/TIC-\d{4}-\d+/', $mensajeSuccess, $coincidencias);
            $numeroTicketCreado = $coincidencias[0] ?? null;
        @endphp

        <div class="ticket-success-card mb-4">
            <div class="ticket-success-icon">
                ✓
            </div>

            <div class="ticket-success-content">
                <span class="ticket-success-label">Ticket registrado correctamente</span>

                <h3 class="ticket-success-title">
                    Tu solicitud fue enviada con éxito
                </h3>

                <p class="ticket-success-text">
                    Guarda tu número de ticket para consultar el estado de tu solicitud.
                </p>

                @if ($numeroTicketCreado)
                    <div class="ticket-number-box">
                        <span class="ticket-number-label">Número de ticket</span>

                        <strong id="numeroTicketCreado">
                            {{ $numeroTicketCreado }}
                        </strong>

                        <button type="button" class="btn btn-light btn-sm btn-copy-ticket" onclick="copiarNumeroTicket()">
                            Copiar número
                        </button>
                    </div>
                @else
                    <p class="mb-0">
                        {{ session('success') }}
                    </p>
                @endif
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes campos:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card solicitante-card h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Datos del solicitante</h5>

                    <div class="solicitante-item">
                        <span class="solicitante-label">Nombre completo</span>
                        <span class="solicitante-value">
                            {{ $persona->nombres }} {{ $persona->apellidos }}
                        </span>
                    </div>

                    <div class="solicitante-item">
                        <span class="solicitante-label">CI</span>
                        <span class="solicitante-value">{{ $persona->ci }}</span>
                    </div>

                    <div class="solicitante-item">
                        <span class="solicitante-label">Cargo</span>
                        <span class="solicitante-value">{{ $persona->cargo }}</span>
                    </div>

                    <div class="solicitante-item">
                        <span class="solicitante-label">Correo institucional</span>
                        <span class="solicitante-value">{{ $persona->correo_institucional }}</span>
                    </div>

                    <div class="solicitante-item">
                        <span class="solicitante-label">Carrera o unidad</span>
                        <span class="solicitante-value">{{ $persona->carrera_unidad }}</span>
                    </div>

                    <div class="solicitante-item">
                        <span class="solicitante-label">Celular</span>
                        <span class="solicitante-value">{{ $persona->celular }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card page-card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('tickets.guardar') }}">
                        @csrf

                        <h5 class="fw-bold mb-3">Selecciona el tipo de ayuda</h5>

                        <div class="row g-3 mb-4">

                            @foreach ($categorias as $categoria)
                                @php
                                    $nombre = strtolower($categoria->nombre);

                                    $badgeClass = 'badge-soporte';
                                    $badgeText = 'Soporte';

                                    if (str_contains($nombre, 'software') || str_contains($nombre, 'desarrollo')) {
                                        $badgeClass = 'badge-software';
                                        $badgeText = 'Software';
                                    } elseif (str_contains($nombre, 'redes')) {
                                        $badgeClass = 'badge-redes';
                                        $badgeText = 'Redes';
                                    } elseif (str_contains($nombre, 'acceso')) {
                                        $badgeClass = 'badge-accesos';
                                        $badgeText = 'Accesos';
                                    } elseif (str_contains($nombre, 'cpd') || str_contains($nombre, 'datacenter')) {
                                        $badgeClass = 'badge-cpd';
                                        $badgeText = 'CPD';
                                    } elseif (str_contains($nombre, 'dba')) {
                                        $badgeClass = 'badge-dba';
                                        $badgeText = 'DBA';
                                    }
                                @endphp

                                <div class="col-md-6 categoria-option">
                                    <input
                                        type="radio"
                                        name="categoria_ticket_id"
                                        id="categoria{{ $categoria->id }}"
                                        value="{{ $categoria->id }}"
                                        class="categoria-radio"
                                        {{ old('categoria_ticket_id') == $categoria->id ? 'checked' : '' }}
                                        required
                                    >

                                    <label for="categoria{{ $categoria->id }}" class="categoria-label">
                                        <span class="categoria-badge {{ $badgeClass }}">
                                            {{ $badgeText }}
                                        </span>

                                        <h6 class="categoria-title">
                                            {{ $categoria->nombre }}
                                        </h6>

                                        <p class="categoria-description">
                                            {{ $categoria->descripcion }}
                                        </p>
                                    </label>
                                </div>
                            @endforeach

                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">
                                Describe el problema o solicitud
                            </label>

                            <textarea
                                name="descripcion"
                                rows="6"
                                class="form-control"
                                placeholder="Ejemplo: No tengo acceso al correo institucional, aparece error al iniciar sesión..."
                                required
                            >{{ old('descripcion') }}</textarea>

                            <small class="text-muted">
                                Explica brevemente qué ocurre, desde cuándo sucede y en qué equipo, sistema o servicio se presenta.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-submit-ticket">
                            Enviar ticket
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>

</div>

@if (session('success'))
    @php
        $mensajeSuccess = session('success');
        preg_match('/TIC-\d{4}-\d+/', $mensajeSuccess, $coincidencias);
        $numeroTicketCreado = $coincidencias[0] ?? null;
    @endphp

    <div class="modal fade" id="modalTicketCreado" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-success-ticket">

                <div class="modal-body text-center p-4 p-md-5">
                    <div class="modal-success-icon">
                        ✓
                    </div>

                    <h3 class="fw-bold mt-3 mb-2">
                        Ticket creado correctamente
                    </h3>

                    <p class="text-muted mb-3">
                        Tu solicitud fue registrada en el sistema. Guarda este número para consultar el estado de tu ticket.
                    </p>

                    @if ($numeroTicketCreado)
                        <div class="modal-ticket-number mb-3">
                            {{ $numeroTicketCreado }}
                        </div>

                        <button type="button" class="btn btn-primary btn-rounded" onclick="copiarNumeroTicket()">
                            Copiar número
                        </button>
                    @else
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mt-3">
                        <button type="button" class="btn btn-outline-secondary btn-rounded" data-bs-dismiss="modal">
                            Entendido
                        </button>

                        <a href="{{ route('dashboard') }}" class="btn btn-success btn-rounded">
                            Ir a mi panel
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endif

<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 2000">
    <div id="toastCopiado" class="toast align-items-center text-bg-primary border-0" role="alert">
        <div class="d-flex">
            <div class="toast-body">
                Número de ticket copiado.
            </div>

            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function copiarNumeroTicket() {
        const elemento = document.getElementById('numeroTicketCreado');

        if (!elemento) {
            return;
        }

        const numero = elemento.innerText.trim();

        navigator.clipboard.writeText(numero).then(() => {
            const toastElemento = document.getElementById('toastCopiado');
            const toast = new bootstrap.Toast(toastElemento);
            toast.show();
        });
    }

    @if (session('success'))
        const modalTicketCreado = new bootstrap.Modal(document.getElementById('modalTicketCreado'));
        modalTicketCreado.show();
    @endif
</script>

</body>
</html>