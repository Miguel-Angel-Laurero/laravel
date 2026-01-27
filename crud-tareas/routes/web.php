<?php
//Este archivo sera nuestro frontcontroller , en el definiremos cada una de las rutas
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TareasController; //usamos "use" en vez de require para cargar archivos
use Illuminate\Support\Facades\Route;

Route::get('/', function(){ return redirect('tareas.cards');});
//estas son las rutas de login y autenticacion
Route::get('/login', [AuthController::class, 'showLogin'])-> name('login');
Route::post('/login', [AuthController::class, 'login'])-> name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])-> name('logout');

//ruta para cards
Route::get('/tareas', [TareasController::class, 'cards'])-> name('tareas.cards');

//solo los usuario logueados pueden acceder a tareas
Route::middleware('auth')->group(function(){
    Route::get('/tareas/manage', [TareasController::class, 'index'])-> name('tareas.index');
    Route::get('/tareas/create', [TareasController::class, 'create'])-> name('tareas.create');
    Route::post('/tareas', [TareasController::class, 'store'])-> name('tareas.store');
    Route::get('/tareas/{tarea}/edit', [TareasController::class, 'edit'])-> name('tareas.edit');
    Route::put('/tareas/{tarea}', [TareasController::class, 'update'])-> name('tareas.update');
    Route::delete('/tareas/{tarea}', [TareasController::class, 'destroy'])-> name('tareas.destroy');

});

