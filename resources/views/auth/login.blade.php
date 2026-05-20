<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema de Tickets UTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>

<div class="login-page">

    <!-- Carrusel de fondo -->
    <div id="carouselLogin" class="carousel slide background-carousel carousel-fade" data-bs-ride="carousel" data-bs-interval="3500">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('../img/portic1.png') }}" alt="Slide 1">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('../img/portic2.png') }}" alt="Slide 2">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('../img/portic3.png') }}" alt="Slide 3">
            </div>
        </div>
    </div>

    <!-- Capa oscura azul -->
    <div class="overlay-layer"></div>

    <!-- Texto decorativo -->
    <div class="system-title">
    <div class="system-box">
        <span class="system-label">Unidad de Tecnologias de Informacion y Comunicaciones</span>

        <h1>TICKETS UTIC</h1>

        <p>
            Plataforma institucional para la gestión de solicitudes de soporte,
            incidencias tecnológicas y atención de servicios en las distintas áreas de la UTIC.
        </p>

        <div class="services-list">
            <span class="badge rounded-pill badge-service">Soporte Técnico</span>
            <span class="badge rounded-pill badge-service">Redes</span>
            <span class="badge rounded-pill badge-service">CPD</span>
            <span class="badge rounded-pill badge-service">DBA</span>
            <span class="badge rounded-pill badge-service">Desarrollo</span>
        </div>
    </div>
</div>

    <!-- Login -->
    <div class="login-wrapper">
        <div class="login-card">

            <img src="{{ asset('../img/logoutic.png') }}" class="login-logo" alt="Logo UTIC">

            <div class="login-title">Iniciar Sesión</div>
            <div class="login-subtitle">
                Accede al sistema con tu usuario y contraseña
            </div>

            @if ($errors->has('login'))
                <div class="alert alert-danger">
                    {{ $errors->first('login') }}
                </div>
            @endif

            @if ($errors->any() && !$errors->has('login'))
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input
                        type="text"
                        name="usuario"
                        class="form-control"
                        value="{{ old('usuario') }}"
                        placeholder="Ingrese su usuario"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Ingrese su contraseña"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-login">
                    Ingresar
                </button>
            </form>

            <div class="login-footer">
                Unidad de Tecnologías de Información y Comunicaciones
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>