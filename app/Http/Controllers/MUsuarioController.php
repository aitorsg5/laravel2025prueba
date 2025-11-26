<?php

namespace App\Http\Controllers;

use App\Models\MUsuario;
use Illuminate\Http\Request;

class MUsuarioController extends Controller
{
        // Mostrar todos los usuarios
    public function index()
    {
        $usuarios = MUsuario::all();
        return response()->json($usuarios);
    }

    // Crear un nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'numero_telefono' => 'nullable|string|max:20',
        ]);

        $usuario = MUsuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'numero_telefono' => $request->numero_telefono,
        ]);

        return response()->json([
            'message' => 'Usuario creado correctamente',
            'usuario' => $usuario
        ], 201);
    }

    // Eliminar un usuario por id
    public function destroy($id)
    {
        $usuario = MUsuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente']);
    }


    // Actualizar usuario desde formulario
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'numero_telefono' => 'nullable|string|max:20',
        ]);

        $usuario = MUsuario::findOrFail($id);

        $usuario->update($request->only(['nombre', 'apellido', 'numero_telefono']));

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }
    // Mostrar la lista de usuarios en Blade
public function indexView()
{
    $usuarios = MUsuario::all();
    return view('usuarios.index', compact('usuarios'));
}

public function createView()
{
    return view('usuarios.create'); // Correcto
}
    // Mostrar formulario de edición
public function editView($id)
{
        $usuario = MUsuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
}

}
