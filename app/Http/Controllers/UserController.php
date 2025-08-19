<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $usuarios = User::Where('rol', '!=', 'admin')->get();
        return view('admin.usuarios.index',compact('usuarios'));
    }

    public function updateRol(Request $request, User $user)
{
    $request->validate([
        'rol' => 'required|in:admin,usuario',
    ]);

    $user->rol = $request->rol;
    $user->save();

    return redirect()->route('admin.usuarios.index')->with('success', 'Rol actualizado correctamente.');
}

}
