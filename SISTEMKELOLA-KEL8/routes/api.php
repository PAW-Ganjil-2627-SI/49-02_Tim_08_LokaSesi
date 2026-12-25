<?php

use App\Http\Controllers\Api\PesertaApiController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::apiResource('peserta', PesertaApiController::class)
    ->parameters(['peserta' => 'peserta'])
    ->names('api.peserta');

Route::get('/tiket', [TiketController::class, 'apiIndex'])->name('api.tiket.index');
Route::get('/tiket/{id}', [TiketController::class, 'apiShow'])
    ->whereNumber('id')
    ->name('api.tiket.show');
