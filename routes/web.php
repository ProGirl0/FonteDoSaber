<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PreInscricaoController;
use Illuminate\Support\Facades\Route;
use App\Models\Curso;
use App\Models\Classe;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/cursos', function () {
    $cursos=Curso::all();

    return view('cursos', compact('cursos'));
});
Route::get('/curso/{id}',[IndexController::class, 'ShowCurso'])->name('curso.show');

Route::get('/dashboard', function () {
    return view('dashboard');

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

Route::prefix('pre-inscricao')->group(function () {
    Route::get('/', [PreInscricaoController::class, 'create'])->name('pre-inscricao.create');
    Route::post('/', [PreInscricaoController::class, 'store'])->name('pre-inscricao.store');
    Route::post('/validar-bi', [PreInscricaoController::class, 'validarBi'])->name('pre-inscricao.validar-bi');
    Route::get('/classes-por-nivel/{nivelId}', [PreInscricaoController::class, 'getClassesPorNivel']);
    Route::get('/confirmacao/{preInscricao}', [PreInscricaoController::class, 'confirmacao'])->name('pre-inscricao.confirmacao');
});

    Route::get('/preInscricaoCurso/{curso}', [PreInscricaoController::class, 'createFromCourse'])->name('pre-inscricao.curso');
});

require __DIR__.'/auth.php';
