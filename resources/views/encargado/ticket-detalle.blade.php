<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del ticket</title>
</head>
<body>

    <h1>Detalle del ticket</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <h2>Información del ticket</h2>

    <p><strong>Número:</strong> {{ $ticket->numero_ticket }}</p>
    <p><strong>Categoría:</strong> {{ $ticket->categoria->nombre }}</p>
    <p><strong>Área:</strong> {{ $ticket->categoria->area->nombre ?? 'Sin área' }}</p>
    <p><strong>Estado actual:</strong> {{ $ticket->estado }}</p>
    <p><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
    <p><strong>Fecha:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

    <hr>

    <h2>Datos del solicitante</h2>

    <p><strong>Nombre:</strong> {{ $ticket->persona->nombres }} {{ $ticket->persona->apellidos }}</p>
    <p><strong>CI:</strong> {{ $ticket->persona->ci }}</p>
    <p><strong>Cargo:</strong> {{ $ticket->persona->cargo }}</p>
    <p><strong>Correo:</strong> {{ $ticket->persona->correo_institucional }}</p>
    <p><strong>Carrera/Unidad:</strong> {{ $ticket->persona->carrera_unidad }}</p>
    <p><strong>Celular:</strong> {{ $ticket->persona->celular }}</p>

    <hr>

    <h2>Cambiar estado</h2>

    <form method="POST" action="{{ route('encargado.ticket.estado', $ticket->id) }}">
        @csrf

        <select name="estado" required>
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

        <button type="submit">Actualizar estado</button>
    </form>

    <br>

    <a href="{{ route('encargado.dashboard') }}">Volver al panel</a>

</body>
</html>