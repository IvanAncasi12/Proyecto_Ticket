<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificar estado del ticket</title>
</head>
<body>

    <h1>Verificar estado del ticket</h1>

    @if ($errors->has('ticket'))
        <p style="color: red;">
            {{ $errors->first('ticket') }}
        </p>
    @endif

    @if ($errors->any() && !$errors->has('ticket'))
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tickets.buscarEstado') }}">
        @csrf

        <label>CI o correo institucional:</label>
        <br>
        <input type="text" name="identificador" value="{{ old('identificador') }}" required>

        <br><br>

        <label>Número de ticket:</label>
        <br>
        <input type="text" name="numero_ticket" value="{{ old('numero_ticket') }}" required>

        <br><br>

        <button type="submit">Buscar ticket</button>
    </form>

    <br>

    <a href="{{ route('dashboard') }}">Volver al inicio</a>

</body>
</html>