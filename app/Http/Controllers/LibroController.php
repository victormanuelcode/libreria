<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Libro;

class LibroController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

public function index()
{
    $libros = Libro::with(['likes', 'comentarios.user']) // carga likes y comentarios
                ->withCount('likes') // para contar likes
                ->orderBy('created_at', 'desc')
                ->get();


    return view('libros.index', compact('libros'));
}

    public function buscar(Request $request)
    {
        $q = $request->input('buscar');
        $libros = Libro::where('titulo','like', "%$q%")
                        ->orWhere('autor','like', "%$q%")
                        ->get();
        return view('libros.index',compact('libros','q'));
    }

    public function like(Libro $libro)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    if ($libro->likes()->where('user_id', $user->id)->exists()) {
        return back(); // ya ha dado like
    }

    $libro->likes()->attach($user->id);
    return back();
}


public function dislike(Libro $libro)
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    $libro->likes()->detach($user->id);

    return back();
}

public function meGusta()
{
    $user = auth()->user();

    // obtiene los libros que el usuario ha dado like
    $libros = $user->likes()->withCount('likes')->with(['comentarios.user'])->latest()->get();

    return view('libros.index', compact('libros'));
}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

     //administrador:

     public function adminIndex()
     {
        $libros = Libro::all();
        return view('admin.libros.index',compact('libros'));
     }

    public function create()
    {
        return view('admin.libros.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|string|min:8',
            'autor' => 'required|string',
            'descripcion' => 'nullable',
            'portada' => 'required|mimes:jpg,jpeg,png|max:5040',
        ]);

        $data['portada'] = $request->file('portada')->store('portadas','public');

        Libro::create($data);
        return redirect()->route('admin.libros.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Libro $libro)
    {
        return view('admin.libros.edit',compact('libro'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Libro $libro)
{
    $data = $request->validate([
        'titulo' => 'required|string|min:8',
        'autor' => 'required|string',
        'descripcion' => 'nullable',
        'portada' => 'nullable|mimes:jpg,jpeg,png|max:5040',
    ]);

    if ($request->hasFile('portada')) {
        $data['portada'] = $request->file('portada')->store('portadas','public');
    }

    $libro->update($data);
    return redirect()->route('admin.libros.index');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Libro $libro)
    {
        $libro->delete();
        return redirect()->route('admin.libros.index');
    }
}
