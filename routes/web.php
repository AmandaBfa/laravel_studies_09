<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    DB::connection()->getPdo();
    echo 'Home';
});

Route::view('/teste', 'teste')->middleware('auth'); // o middeleware diz que so pode entrar nessa rota se estiver autenticado

Route::get('/login', function () {
    echo 'formulário de login!';
})->name('login');

// cria condições para aplicar o mesmo middleware a um grupo de rotas
Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        echo 'formulário de registro';
    })->name('register');
});

// aplicando o middleware de forma especifica para uma rota
Route::get('/register', function () {
    echo 'formulário de registro';
})->name('register')->middleware('guest');
