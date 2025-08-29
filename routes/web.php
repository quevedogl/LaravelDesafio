<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarefaController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/tarefas', TarefaController::class);

Route::get('/tarefass', [TarefaController::class, 'index']);
