<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Libro;

class AdminController extends Controller
{
    // Mostrar todos los libros
   public function librosIndex()
{
    $libros = Libro::all();
    
    // Calcular estadísticas de forma segura
    $totalLibros = $libros->count();
    $totalLikes = $libros->sum(function($libro) {
        return is_numeric($libro->likes) ? (int)$libro->likes : 0;
    });
    
    return view('admin.libros.index', compact('libros', 'totalLibros', 'totalLikes'));
}

    // Mostrar el formulario de creación de libro
    public function createLibro()
    {
        return view('admin.libros.create');
    }

    // Guardar un nuevo libro
    public function storeLibro(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|min:3',
            'autor' => 'required|string',
            'descripcion' => 'nullable',
            'portada' => 'required|mimes:jpg,jpeg,png|max:5040',
        ]);

        if ($request->hasFile('portada')) {
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        Libro::create($data);
        return redirect()->route('admin.libros.index')->with('success', 'Libro creado con éxito');
    }

    // Mostrar formulario de edición de un libro
    public function editLibro(Libro $libro)
    {
        return view('admin.libros.edit', compact('libro'));
    }

    // Actualizar un libro
    public function updateLibro(Request $request, Libro $libro)
    {
        $data = $request->validate([
            'titulo' => 'required|string|min:3',
            'autor' => 'required|string',
            'descripcion' => 'nullable',
            'portada' => 'nullable|mimes:jpg,jpeg,png|max:5040',
        ]);

        if ($request->hasFile('portada')) {
            $data['portada'] = $request->file('portada')->store('portadas', 'public');
        }

        $libro->update($data);
        return redirect()->route('admin.libros.index')->with('success', 'Libro actualizado correctamente');
    }

    // Eliminar un libro
    public function destroyLibro(Libro $libro)
    {
        $libro->delete();
        return redirect()->route('admin.libros.index')->with('success', 'Libro eliminado correctamente');
    }
}
