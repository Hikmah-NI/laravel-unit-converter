<?php

use App\Http\Controllers\UnitConverterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [UnitConverterController::class, 'index'])
    ->name('converter.index');

Route::get('/converter/{category}', [UnitConverterController::class, 'show'])
    ->whereIn('category', ['length', 'weight', 'temperature'])
    ->name('converter.show');

Route::post('/converter/{category}', [UnitConverterController::class, 'convert'])
    ->whereIn('category', ['length', 'weight', 'temperature'])
    ->name('converter.convert');