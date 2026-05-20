<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado del ticket</title>
</head>
<body>

    <h1>Estado del ticket</h1>

    <p><strong>Número de ticket:</strong> {{ $ticket->numero_ticket }}</p>

    <p>
        <strong>Solicitante:</strong>
        {{ $ticket->persona->nombres }} {{ $ticket->persona->apellidos }}
    </p>

    <p><strong>CI:</strong> {{ $ticket->persona->ci }}</p>

    <p>
        <strong>Correo institucional:</strong>
        {{ $ticket->persona->correo_institucional }}
    </p>

    <p>
        <strong>Categoría:</strong>
        {{ $ticket->categoria->nombre }}
    </p>

    <p>
        <strong>Descripción:</strong>
        {{ $ticket->descripcion }}
    </p>

    <p>
        <strong>Estado actual:</strong>

        @if ($ticket->estado == 'en_proceso')
            En proceso
        @elseif ($ticket->estado == 'arreglado')
            Arreglado
        @elseif ($ticket->estado == 'terminado')
            Terminado
        @endif
    </p>

    <p>
        <strong>Fecha de creación:</strong>
        {{ $ticket->created_at->format('d/m/Y H:i') }}
    </p>

    <br>

    <a href="{{ route('tickets.verificar') }}">Buscar otro ticket</a>
    <br><br>

    <a href="{{ route('dashboard') }}">Volver al inicio</a>

</body>
</html>