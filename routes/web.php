<?php

use App\Http\Controllers\Admin\AdminCandidaturaController;
use App\Http\Controllers\CandidaturaPublicController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rotas Públicas - Sistema de Candidaturas
|--------------------------------------------------------------------------
*/

Route::get('/', [CandidaturaPublicController::class, 'index'])->name('candidaturas.index');
Route::get('/candidatura/formulario', [CandidaturaPublicController::class, 'formulario'])->name('candidaturas.formulario');
Route::post('/candidatura', [CandidaturaPublicController::class, 'store'])->name('candidaturas.store');
Route::get('/candidatura/sucesso', [CandidaturaPublicController::class, 'sucesso'])->name('candidaturas.sucesso');

/*
|--------------------------------------------------------------------------
| Rotas Administrativas - Requer Autenticação
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    // Lista de candidaturas
    Route::get('/candidaturas', [AdminCandidaturaController::class, 'index'])->name('candidaturas.index');
    
    // Visualizar candidatura específica
    Route::get('/candidaturas/{id}', [AdminCandidaturaController::class, 'show'])->name('candidaturas.show');
    
    // Gerar relatório PDF
    Route::get('/candidaturas/{id}/relatorio', [AdminCandidaturaController::class, 'gerarRelatorio'])->name('candidaturas.relatorio');
    
    // Excluir candidatura
    Route::delete('/candidaturas/{id}', [AdminCandidaturaController::class, 'destroy'])->name('candidaturas.destroy');
});

/*
|--------------------------------------------------------------------------
| Dashboard - Redirecionar para Admin
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('admin.candidaturas.index');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rotas de Perfil do Breeze (Opcional - pode manter ou remover)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Rotas de Autenticação do Breeze
| Essas rotas são incluídas automaticamente pelo Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';