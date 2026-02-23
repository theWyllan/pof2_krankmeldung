<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KrankmeldungController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/krankmeldungen', [KrankmeldungController::class, 'create']);
// Route::post('/krankmeldung', [KrankmeldungController::class, 'store']);

// Add index so GET /krankmeldungen is handled (shows overview)
Route::resource('krankmeldungen', KrankmeldungController::class, ['parameters' => ['krankmeldungen' => 'krankmeldung']])->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
