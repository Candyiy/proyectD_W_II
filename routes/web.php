<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\AuditoriaPDFController;
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/documentos/ver/{documento}', [DocumentoController::class, 'ver'])
        ->name('documentos.ver');

    Route::get('/documentos/descargar/{documento}', [DocumentoController::class, 'descargar'])
        ->name('documentos.descargar');
});



//documento routes users

Route::livewire('documento','pages::documento.lista')
    ->middleware('auth')->name('documento');

Route::livewire('/elegido/{item}','pages::documento.elegido')
    ->middleware('auth')->name('elegido');


Route::livewire('/mis-documentos','pages::documento.mis-documentos')
    ->middleware('auth')->name('mis-documentos');

Route::livewire('historial-pagos','pages::documento.historial-pagos')
    ->middleware('auth')->name('historial-pagos');



Route::livewire('vendido','pages::documento.vendido')
    ->middleware('auth')->name('vendido');


Route::livewire('acceso','pages::admin.acceso')
    ->middleware('auth')->name('acceso');





Route::get('/auditoria/pdf', [AuditoriaPDFController::class, 'export'])->name('auditoria.pdf');


//admin routes

Route::livewire('pagopendiente','pages::admin.pago-pendiente')
    ->middleware('auth')->name('pagopendiente');


Route::livewire('/usuario','pages::usuario.lista')
    ->middleware('auth')->name('usuario');


require __DIR__.'/settings.php';
