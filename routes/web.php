<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectoControlador;
use App\Http\Controllers\TareaControlador;

Route::get('/', [ProyectoControlador::class, 'listar'])->name('proyectos.lista');

Route::get('/proyectos', [ProyectoControlador::class, 'listar']);
Route::get('/proyectos/nuevo', [ProyectoControlador::class, 'nuevo'])->name('proyectos.nuevo');
Route::post('/proyectos', [ProyectoControlador::class, 'guardar'])->name('proyectos.guardar');
Route::get('/proyectos/{id_proyecto}', [ProyectoControlador::class, 'detalle'])->name('proyectos.detalle');
Route::get('/proyectos/{id_proyecto}/editar', [ProyectoControlador::class, 'editar'])->name('proyectos.editar');
Route::put('/proyectos/{id_proyecto}', [ProyectoControlador::class, 'actualizar'])->name('proyectos.actualizar');

Route::post('/proyectos/{id_proyecto}/tareas', [TareaControlador::class, 'guardar'])->name('tareas.guardar');
Route::get('/tareas/{id_tarea}/editar', [TareaControlador::class, 'editar'])->name('tareas.editar');
Route::put('/tareas/{id_tarea}', [TareaControlador::class, 'actualizar'])->name('tareas.actualizar');
