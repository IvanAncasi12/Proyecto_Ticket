<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Usuario - Sistema de Tickets UTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/usuario.css') }}" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark user-navbar">
    <div class="container user-container">
        <a class="navbar-brand fw-bold" href="#">
            Sistema de Tickets UTIC
        </a>

        <form method="POST" action="{{ route('logout') }}" class="d-flex">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Cerrar sesión
            </button>
        </form>
    </div>
</nav>

<div class="container user-container py-4">

    <div class="card welcome-card mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge bg-primary mb-3">Panel de usuario</span>

                    <h2 class="welcome-title mb-2">
                        Bienvenido, {{ session('nombre_completo') }}
                    </h2>

                    <p class="welcome-text mb-0">
                        Desde este panel puedes crear una nueva solicitud, verificar el estado de tus tickets
                        y revisar los servicios disponibles por cada área de TIC.
                    </p>
                </div>

                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <span class="badge rounded-pill bg-light text-primary px-3 py-2">
                        Mesa de Ayuda UTIC
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card action-card h-100">
                <div class="card-body p-4">
                    <div class="action-icon icon-blue">
                        📝
                    </div>

                    <span class="badge bg-primary mb-2">Solicitud</span>

                    <h5>Abrir ticket nuevo</h5>

                    <p>
                        Registra una solicitud de soporte o asistencia tecnológica.
                    </p>

                    <a href="{{ route('tickets.crear') }}" class="btn btn-primary w-100">
                        Abrir ticket
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card action-card h-100">
                <div class="card-body p-4">
                    <div class="action-icon icon-green">
                        🔎
                    </div>

                    <span class="badge bg-success mb-2">Consulta</span>

                    <h5>Verificar estado</h5>

                    <p>
                        Consulta el estado actual de un ticket ya registrado.
                    </p>

                    <button type="button" class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#modalMisTickets">
                        Verificar ticket
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card action-card h-100">
                <div class="card-body p-4">
                    <div class="action-icon icon-cyan">
                        📌
                    </div>

                    <span class="badge bg-info mb-2">Información</span>

                    <h5>Servicios disponibles</h5>

                    <p>
                        Revisa qué atiende cada área antes de crear tu ticket.
                    </p>

                    <a href="#servicios" class="btn btn-info text-white w-100">
                        Ver servicios
                    </a>
                </div>
            </div>
        </div>

    </div>

    <section class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3 class="section-title mb-1">Mis tickets creados</h3>
                <p class="section-subtitle mb-0">
                    Revisa rápidamente el número y área de tus tickets registrados.
                </p>
            </div>
        </div>

        @if ($misTickets->count() > 0)
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Número de ticket</th>
                                    <th>Área</th>
                                    <th>Detalle</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($misTickets as $ticket)
                                    <tr>
                                        <td>
                                            <strong>{{ $ticket->numero_ticket }}</strong>
                                        </td>

                                        <td>
                                            {{ $ticket->categoria->area->nombre ?? 'Sin área' }}
                                        </td>

                                        <td>
                                            <button
                                                type="button"
                                                class="btn btn-outline-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalTicketUsuario{{ $ticket->id }}"
                                            >
                                                Ver detalle
                                            </button>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="modalTicketUsuario{{ $ticket->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        Detalle del ticket {{ $ticket->numero_ticket }}
                                                    </h5>

                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <p>
                                                        <strong>Número de ticket:</strong>
                                                        {{ $ticket->numero_ticket }}
                                                    </p>

                                                    <p>
                                                        <strong>Categoría:</strong>
                                                        {{ $ticket->categoria->nombre }}
                                                    </p>

                                                    <p>
                                                        <strong>Área:</strong>
                                                        {{ $ticket->categoria->area->nombre ?? 'Sin área' }}
                                                    </p>

                                                    <p>
                                                        <strong>Estado actual:</strong>

                                                        @if ($ticket->estado == 'en_proceso')
                                                            <span class="badge bg-warning text-dark">En proceso</span>
                                                        @elseif ($ticket->estado == 'arreglado')
                                                            <span class="badge bg-primary">Arreglado</span>
                                                        @elseif ($ticket->estado == 'terminado')
                                                            <span class="badge bg-success">Terminado</span>
                                                        @endif
                                                    </p>

                                                    <p>
                                                        <strong>Descripción:</strong>
                                                        {{ $ticket->descripcion }}
                                                    </p>

                                                    <p>
                                                        <strong>Fecha de creación:</strong>
                                                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                                                    </p>

                                                    <p>
                                                        <strong>Última actualización:</strong>
                                                        {{ $ticket->updated_at->format('d/m/Y H:i') }}
                                                    </p>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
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
                </div>
            </div>
        @else
            <div class="alert alert-info">
                Todavía no registraste ningún ticket.
            </div>
        @endif
    </section>

    <section id="servicios">
        <div class="mb-3">
            <h3 class="section-title">Servicios disponibles por área</h3>
            <p class="section-subtitle">
                Selecciona un área para ver qué tipo de solicitudes puedes registrar.
            </p>
        </div>

        <div class="filter-wrapper mb-4">
            <button class="btn btn-outline-primary btn-sm rounded-pill me-2 mb-2 filtro-area active" data-area="todos">
                Todos
            </button>

            <button class="btn btn-outline-primary btn-sm rounded-pill me-2 mb-2 filtro-area" data-area="soporte">
                Soporte y Mantenimiento
            </button>

            <button class="btn btn-outline-success btn-sm rounded-pill me-2 mb-2 filtro-area" data-area="software">
                Desarrollo de Software
            </button>

            <button class="btn btn-outline-warning btn-sm rounded-pill me-2 mb-2 filtro-area" data-area="redes">
                Redes
            </button>

            <button class="btn btn-outline-danger btn-sm rounded-pill me-2 mb-2 filtro-area" data-area="accesos">
                Accesos
            </button>

            <button class="btn btn-outline-dark btn-sm rounded-pill me-2 mb-2 filtro-area" data-area="cpd">
                CPD
            </button>

            <button class="btn btn-outline-secondary btn-sm rounded-pill me-2 mb-2 filtro-area" data-area="dba">
                DBA (Adminstracion de Base de Datos)
            </button>
        </div>

        <div class="row g-4" id="contenedor-servicios">

            <div class="col-md-6 col-lg-4 servicio-card" data-area="soporte">
                <div class="card service-card service-soporte h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-2">Soporte y Mantenimiento</span>
                        <h5>Soporte / Mantenimiento</h5>
                        <p>
                            Atención de problemas relacionados con equipos tecnológicos.
                        </p>
                        <ul>
                            <li>Mantenimiento de computadoras</li>
                            <li>Revisión de impresoras</li>
                            <li>Instalación de software</li>
                            <li>Problemas de funcionamiento de equipos</li>
                        </ul>
                        <a href="{{ route('tickets.crear') }}" class="btn btn-outline-primary btn-sm">
                            Solicitar esta ayuda
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 servicio-card" data-area="software">
                <div class="card service-card service-software h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-success mb-2">Desarrollo de Software</span>
                        <h5>Proyectos y desarrollo</h5>
                        <p>
                            Atención de solicitudes relacionadas con sistemas y aplicaciones.
                        </p>
                        <ul>
                            <li>Desarrollo de sistemas</li>
                            <li>Mejoras de aplicaciones</li>
                            <li>Soporte de software institucional</li>
                            <li>Reportes o fallas en sistemas</li>
                        </ul>
                        <a href="{{ route('tickets.crear') }}" class="btn btn-outline-success btn-sm">
                            Solicitar esta ayuda
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 servicio-card" data-area="redes">
                <div class="card service-card service-redes h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-warning text-dark mb-2">Redes</span>
                        <h5>Redes e infraestructura</h5>
                        <p>
                            Atención de problemas de conectividad e infraestructura de red.
                        </p>
                        <ul>
                            <li>Problemas de internet</li>
                            <li>Puntos de red</li>
                            <li>Cableado estructurado</li>
                            <li>Conectividad institucional</li>
                        </ul>
                        <a href="{{ route('tickets.crear') }}" class="btn btn-outline-warning btn-sm">
                            Solicitar esta ayuda
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 servicio-card" data-area="accesos">
                <div class="card service-card service-accesos h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-danger mb-2">Accesos</span>
                        <h5>Soporte y problemas de acceso</h5>
                        <p>
                            Atención de problemas relacionados con cuentas y accesos.
                        </p>
                        <ul>
                            <li>Recuperación de contraseñas</li>
                            <li>Problemas con correo institucional</li>
                            <li>Acceso a plataformas</li>
                            <li>Bloqueos o errores de autenticación</li>
                        </ul>
                        <a href="{{ route('tickets.crear') }}" class="btn btn-outline-danger btn-sm">
                            Solicitar esta ayuda
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 servicio-card" data-area="cpd">
                <div class="card service-card service-cpd h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-dark mb-2">CPD</span>
                        <h5>CPD / Datacenter</h5>
                        <p>
                            Atención de servicios relacionados con servidores e infraestructura crítica.
                        </p>
                        <ul>
                            <li>Servidores institucionales</li>
                            <li>Servicios alojados</li>
                            <li>Caídas de servicios internos</li>
                            <li>Infraestructura del centro de datos</li>
                        </ul>
                        <a href="{{ route('tickets.crear') }}" class="btn btn-outline-dark btn-sm">
                            Solicitar esta ayuda
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 servicio-card" data-area="dba">
                <div class="card service-card service-dba h-100">
                    <div class="card-body p-4">
                        <span class="badge bg-secondary mb-2">Adminstracion de Bsse de Datos</span>
                        <h5>DBA</h5>
                        <p>
                            Atención de solicitudes relacionadas con bases de datos.
                        </p>
                        <ul>
                            <li>Consultas de base de datos</li>
                            <li>Respaldos y restauraciones</li>
                            <li>Problemas de acceso a datos</li>
                            <li>Revisión de errores en bases de datos</li>
                        </ul>
                        <a href="{{ route('tickets.crear') }}" class="btn btn-outline-secondary btn-sm">
                            Solicitar esta ayuda
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

</div>

<div class="modal fade" id="modalMisTickets" tabindex="-1" aria-labelledby="modalMisTicketsLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalMisTicketsLabel">
                    Verificar estado de mis tickets
                </h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">

                <p class="text-muted">
                    Ingresa el número de ticket para encontrar rápidamente el estado de tu solicitud.
                </p>

                <div class="mb-3">
                    <label class="form-label fw-bold">Buscar por número de ticket</label>
                    <input
                        type="text"
                        id="buscarTicketUsuario"
                        class="form-control"
                        placeholder="Ejemplo: TIC-2026-0012"
                    >
                </div>

                @if ($misTickets->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Número</th>
                                    <th>Categoría</th>
                                    <th>Área</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>

                            <tbody id="tablaTicketsUsuario">
                                @foreach ($misTickets as $ticket)
                                    <tr class="fila-ticket-usuario" data-numero="{{ strtolower($ticket->numero_ticket) }}">
                                        <td>
                                            <strong>{{ $ticket->numero_ticket }}</strong>
                                        </td>

                                        <td>{{ $ticket->categoria->nombre }}</td>

                                        <td>{{ $ticket->categoria->area->nombre ?? 'Sin área' }}</td>

                                        <td>
                                            @if ($ticket->estado == 'en_proceso')
                                                <span class="badge bg-warning text-dark">En proceso</span>
                                            @elseif ($ticket->estado == 'arreglado')
                                                <span class="badge bg-primary">Arreglado</span>
                                            @elseif ($ticket->estado == 'terminado')
                                                <span class="badge bg-success">Terminado</span>
                                            @endif
                                        </td>

                                        <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <p id="mensajeSinResultados" class="text-muted d-none">
                            No se encontró ningún ticket con ese número.
                        </p>
                    </div>
                @else
                    <div class="alert alert-info mb-0">
                        Aún no tienes tickets registrados.
                    </div>
                @endif

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const botonesFiltro = document.querySelectorAll('.filtro-area');
    const tarjetasServicio = document.querySelectorAll('.servicio-card');

    botonesFiltro.forEach(boton => {
        boton.addEventListener('click', function () {
            const areaSeleccionada = this.getAttribute('data-area');

            botonesFiltro.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            tarjetasServicio.forEach(tarjeta => {
                const areaTarjeta = tarjeta.getAttribute('data-area');

                if (areaSeleccionada === 'todos' || areaSeleccionada === areaTarjeta) {
                    tarjeta.style.display = 'block';
                } else {
                    tarjeta.style.display = 'none';
                }
            });
        });
    });

    const inputBuscarTicket = document.getElementById('buscarTicketUsuario');
    const filasTicketsUsuario = document.querySelectorAll('.fila-ticket-usuario');
    const mensajeSinResultados = document.getElementById('mensajeSinResultados');

    if (inputBuscarTicket) {
        inputBuscarTicket.addEventListener('keyup', function () {
            const texto = this.value.toLowerCase().trim();
            let encontrados = 0;

            filasTicketsUsuario.forEach(fila => {
                const numero = fila.getAttribute('data-numero');

                if (numero.includes(texto)) {
                    fila.style.display = '';
                    encontrados++;
                } else {
                    fila.style.display = 'none';
                }
            });

            if (mensajeSinResultados) {
                if (encontrados === 0 && texto !== '') {
                    mensajeSinResultados.classList.remove('d-none');
                } else {
                    mensajeSinResultados.classList.add('d-none');
                }
            }
        });
    }
</script>

</body>
</html>