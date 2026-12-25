<?php

use App\Http\Controllers\Api\PesertaApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('peserta', PesertaApiController::class)
    ->parameters(['peserta' => 'peserta'])
    ->names('api.peserta');