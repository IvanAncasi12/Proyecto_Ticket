<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del ticket - Administrador</title>
</head>
<body>

    <h1>Detalle del ticket</h1>

    <h2>Información del ticket</h2>

    <p><strong>Número:</strong> {{ $ticket->numero_ticket }}</p>
    <p><strong>Categoría:</strong> {{ $ticket->categoria->nombre }}</p>
    <p><strong>Área:</strong> {{ $ticket->categoria->area->nombre ?? 'Sin área' }}</p>

    <p>
        <strong>Estado:</strong>
        @if ($ticket->estado == 'en_proceso')
            En proceso
        @elseif ($ticket->estado == 'arreglado')
            Arreglado
        @elseif ($ticket->estado == 'terminado')
            Terminado
        @endif
    </p>
            @if (session('success'))
            <p style="color: green;">
                {{ session('success') }}
            </p>
                @endif

        <h3>Cambiar estado</h3>

        <form method="POST" action="{{ route('admin.ticket.estado', $ticket->id) }}">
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

    <p><strong>Descripción:</strong> {{ $ticket->descripcion }}</p>
    <p><strong>Fecha de creación:</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Última actualización:</strong> {{ $ticket->updated_at->format('d/m/Y H:i') }}</p>

    <hr>

    <h2>Datos del solicitante</h2>

    <p><strong>Nombre:</strong> {{ $ticket->persona->nombres }} {{ $ticket->persona->apellidos }}</p>
    <p><strong>CI:</strong> {{ $ticket->persona->ci }}</p>
    <p><strong>Cargo:</strong> {{ $ticket->persona->cargo }}</p>
    <p><strong>Correo institucional:</strong> {{ $ticket->persona->correo_institucional }}</p>
    <p><strong>Carrera/Unidad:</strong> {{ $ticket->persona->carrera_unidad }}</p>
    <p><strong>Celular:</strong> {{ $ticket->persona->celular }}</p>

    <br>

    <a href="{{ route('admin.dashboard') }}">Volver al panel administrador</a>

</body>
</html>