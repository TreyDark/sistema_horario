<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\TurmaController;
use App\Http\Controllers\DisciplinaController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\UserController;

Route::get('/calendario', function () {
    return view('horarios.calendario');
});

Route::get('/api/horarios', [HorarioController::class, 'calendario']);


Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/cursos/create', [CursoController::class, 'create']);
    Route::post('/cursos', [CursoController::class, 'store']);
});
Route::get('/turmas', [TurmaController::class, 'index']);
/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PERFIL
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| COORDENADOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:coordenador'])->group(function () {

    Route::get('/turmas/create', [TurmaController::class, 'create']);
    Route::post('/turmas', [TurmaController::class, 'store']);

    Route::get('/disciplinas/create', [DisciplinaController::class, 'create']);
    Route::post('/disciplinas', [DisciplinaController::class, 'store']);

    Route::resource('horarios', HorarioController::class);
});

/*
|--------------------------------------------------------------------------
| ADMIN / PROFESSOR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->get('/admin', function () {
    return "Área do Admin";
});

Route::middleware(['auth', 'role:professor'])->get('/professor', function () {
    return "Área do Professor";
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/users/create', [UserController::class, 'create']);

    Route::post('/users', [UserController::class, 'store']);

});
require __DIR__.'/auth.php';