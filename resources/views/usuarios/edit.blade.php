<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
</head>
<body>
    <h1>Editar Usuario</h1>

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

    <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="{{ old('nombre', $usuario->nombre) }}"><br><br>

        <label>Apellido:</label><br>
        <input type="text" name="apellido" value="{{ old('apellido', $usuario->apellido) }}"><br><br>

        <label>Teléfono:</label><br>
        <input type="text" name="numero_telefono" value="{{ old('numero_telefono', $usuario->numero_telefono) }}"><br><br>

        <button type="submit">Actualizar Usuario</button>
    </form>
</body>
</html>
