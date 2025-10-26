<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aluno;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $alunos = $user->alunos;
        return view('dashboard', compact('user', 'alunos'));
    }

    public function delete($id)
    {
        $aluno = Aluno::findOrFail($id);

        // garante que pertence ao usuário logado
        if ($aluno->user_id !== Auth::id()) {
            abort(403, 'Acesso negado');
        }

        $aluno->delete();

        return redirect('/dashboard')->with('success', 'Aluno removido com sucesso!');
    }

    public function redirectToCreate()
    {
        return redirect('/alunos/create');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
