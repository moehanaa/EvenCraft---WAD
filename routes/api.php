<?php

use App\Http\Controllers\Api\TicketCategoryController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - EventCraft (Laravel 11)
| Modul Kategori Tiket & Benefit (Individu C)
|--------------------------------------------------------------------------
*/

Route::name('api.')->group(function () {
    // REST API Endpoint Kategori Tiket (Tahap 1: Tanpa Login)
    Route::apiResource('tickets', TicketCategoryController::class);
    Route::apiResource('tiket', TicketCategoryController::class, ['parameters' => ['tiket' => 'ticket']]);
});
