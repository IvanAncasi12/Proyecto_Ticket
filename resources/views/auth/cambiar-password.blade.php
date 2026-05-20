<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar contraseña - Sistema de Tickets UTIC</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">
</head>
<body>

<div class="password-page">

    <div class="password-card">

        <div class="text-center mb-4">
            <div class="password-icon">
                🔐
            </div>

            <h2 class="fw-bold mt-3">
                Cambia tu contraseña
            </h2>

            <p class="text-muted">
                Por seguridad, debes cambiar tu contraseña inicial antes de continuar.
            </p>
        </div>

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

        <form method="POST" action="{{ route('password.guardar') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-bold">
                    Contraseña actual
                </label>

                <input
                    type="password"
                    name="password_actual"
                    class="form-control"
                    placeholder="Ingresa tu contraseña actual"
                    required
                >

                <small class="text-muted">
                    Si es tu primer ingreso, esta contraseña normalmente es tu número de CI.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">
                    Nueva contraseña
                </label>

                <input
                    type="password"
                    name="password_nueva"
                    class="form-control"
                    placeholder="Crea una nueva contraseña"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">
                    Confirmar nueva contraseña
                </label>

                <input
                    type="password"
                    name="password_nueva_confirmation"
                    class="form-control"
                    placeholder="Repite la nueva contraseña"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Guardar nueva contraseña
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
            @csrf

            <button type="submit" class="btn btn-outline-secondary btn-sm">
                Cerrar sesión
            </button>
        </form>

    </div>

</div>

</body>
</html>