<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlunoController;

Route::get('/', function () {
    return view('login');
});

Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    
    if (!Auth::attempt($credentials)) {
        return back()->withErrors(['email' => 'Credenciais inválidas']);
    }

    $user = Auth::user();
    $token = $user->createToken('auth_token')->plainTextToken;
    session(['auth_token' => $token]);

    return redirect('/dashboard');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logout', [DashboardController::class, 'logout'])->name('logout');
    Route::get('/alunos/create', [DashboardController::class, 'redirectToCreate'])->name('alunos.create');
    Route::get('/alunos/delete/{id}', [DashboardController::class, 'delete'])->name('alunos.delete');
});



Route::middleware(['auth'])->group(function () {
    Route::get('/alunos/create', [AlunoController::class, 'create'])->name('alunos.create');
    Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');
});

