<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Curso;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function create()
    {
        return view('users.create', [
            'cursos' => Curso::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'role' => 'required',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Se for coordenador
        if ($request->role == 'coordenador' && $request->curso_id) {

            $curso = Curso::find($request->curso_id);

            $curso->coordenador_id = $user->id;

            $curso->save();
        }

        return redirect()->back()->with('success', 'Utilizador criado!');
    }
}