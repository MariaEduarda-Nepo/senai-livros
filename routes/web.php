<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\RelatorioController;

// Rota raiz → sempre vai para entrar/cadastrar (sem pular login)
Route::get('/', fn() => view('splash'));

// Autenticação (sem middleware)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/cadastro', [AuthController::class, 'showCadastro'])->name('cadastro');
Route::post('/cadastro', [AuthController::class, 'cadastro']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─────────────────────────────────────────────
// Rotas para TODOS os usuários logados (admin e user)
// ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/home', fn() => view('home'))->name('home');
    Route::get('/perfil', fn() => view('perfil'))->name('perfil');

    Route::get('/estoque', [LivroController::class, 'index'])->name('livros.index');

    Route::get('/relatorio', [RelatorioController::class, 'index'])->name('relatorio');
});

// ─────────────────────────────────────────────
// Rotas somente para ADMIN (criar, editar, excluir)
// ─────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->group(function () {

    // Rotas estáticas primeiro (antes de qualquer {livro})
    Route::get('/cursos/novo', [\App\Http\Controllers\CursosController::class, 'create'])->name('cursos.create');
    Route::post('/cursos', [\App\Http\Controllers\CursosController::class, 'store'])->name('cursos.store');

    Route::get('/livros/novo', [LivroController::class, 'create'])->name('livros.create');
    Route::post('/livros', [LivroController::class, 'store'])->name('livros.store');

    Route::get('/livros/{livro}/editar', [LivroController::class, 'edit'])->name('livros.edit');
    Route::put('/livros/{livro}', [LivroController::class, 'update'])->name('livros.update');
    Route::delete('/livros/{livro}', [LivroController::class, 'destroy'])->name('livros.destroy');

    Route::post('/livros/{livro}/entrada', [LivroController::class, 'entrada'])->name('livros.entrada');
    Route::post('/livros/{livro}/saida', [LivroController::class, 'saida'])->name('livros.saida');
});

// ─────────────────────────────────────────────
// Rota dinâmica {livro} por último (evita capturar "novo", "editar", etc.)
// ─────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/livros/{livro}', [LivroController::class, 'show'])->name('livros.show');
});