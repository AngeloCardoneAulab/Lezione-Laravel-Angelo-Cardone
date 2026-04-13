<?php


use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class , 'homepage' ]  )->name('homePage');
Route::get( '/chi-siamo', [PublicController::class, 'chiSiamo'] )->name('chi-siamo');


// ROTTA PARAMETRICA : SE QUESTA HA AL SUO INTERNO UN PARAMETRO QUESTO DOBBIAMO USARLO. 
Route::get('chi-siamo/dettaglio{id}', [PublicController::class, 'student'] )->name("chi-siamo-dettaglio");



