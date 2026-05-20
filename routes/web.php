<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EncargadoController;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/tickets/crear', [TicketController::class, 'crear'])->name('tickets.crear');
Route::post('/tickets/guardar', [TicketController::class, 'guardar'])->name('tickets.guardar');

Route::get('/tickets/verificar', [TicketController::class, 'verificar'])->name('tickets.verificar');
Route::post('/tickets/verificar', [TicketController::class, 'buscarEstado'])->name('tickets.buscarEstado');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/tickets/{id}', [AdminController::class, 'verTicket'])
    ->name('admin.ticket.detalle');
    
Route::post('/admin/tickets/{id}/estado', [AdminController::class, 'actualizarEstado'])
    ->name('admin.ticket.estado');

Route::post('/admin/tickets/{id}/archivar', [AdminController::class, 'archivarTicket'])
    ->name('admin.ticket.archivar');

Route::get('/encargado/dashboard', [EncargadoController::class, 'dashboard'])->name('encargado.dashboard');

Route::get('/encargado/tickets/{id}', [EncargadoController::class, 'verTicket'])
    ->name('encargado.ticket.detalle');

Route::post('/encargado/tickets/{id}/estado', [EncargadoController::class, 'actualizarEstado'])
    ->name('encargado.ticket.estado');

Route::post('/encargado/notificaciones/{id}/leer', [EncargadoController::class, 'marcarNotificacionLeida'])
    ->name('encargado.notificacion.leer');

Route::post('/encargado/tickets/{id}/archivar', [EncargadoController::class, 'archivarTicket'])
    ->name('encargado.ticket.archivar');

Route::get('/cambiar-password', [AuthController::class, 'mostrarCambiarPassword'])
    ->name('password.cambiar');

Route::post('/cambiar-password', [AuthController::class, 'guardarCambiarPassword'])
    ->name('password.guardar');