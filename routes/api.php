<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadNoteController;

Route::get('/leads', [LeadController::class, 'index']);
Route::post('/leads/{lead}/notes', [LeadNoteController::class, 'store']);