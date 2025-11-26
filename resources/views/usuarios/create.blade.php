<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
</head>
<body>
    <h1>Crear Usuario</h1>
    <a href="{{ route('usuarios.index') }}">← Volver a la lista</a>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="{{ old('nombre') }}"><br><br>

        <label>Apellido:</label><br>
        <input type="text" name="apellido" value="{{ old('apellido') }}"><br><br>

        <label>Teléfono:</label><br>
        <input type="text" name="numero_telefono" value="{{ old('numero_telefono') }}"><br><br>

        <button type="submit">Crear Usuario</button>
    </form>
</body>
</html>
