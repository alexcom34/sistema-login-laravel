<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use Illuminate\Support\Facades\Auth;

class AlunoController extends Controller
{

   public function create()
    {
    return view('aluno_create');
    }


    
    public function store(Request $request)
    {
        $request->validate([
            'nome'  => 'required|string|max:255',
            'email' => 'required|email|unique:alunos,email',
            'idade' => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        $user->alunos()->create([
            'nome'  => $request->nome,
            'email' => $request->email,
            'idade' => $request->idade,
        ]);

        return redirect('/dashboard')->with('success', 'Aluno cadastrado com sucesso!');
    }
}
