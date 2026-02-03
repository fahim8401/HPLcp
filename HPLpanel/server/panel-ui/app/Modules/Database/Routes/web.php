<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Database\Controllers\DatabaseServerController;
use App\Modules\Database\Controllers\DatabaseController;

Route::prefix('database')->name('database.')->group(function () {
    // Server Management
    Route::resource('servers', DatabaseServerController::class);
    
    // Database Management
    Route::get('databases', [DatabaseController::class, 'index'])->name('databases.index');
    Route::post('databases', [DatabaseController::class, 'store'])->name('databases.store');
    Route::delete('databases/{id}', [DatabaseController::class, 'destroy'])->name('databases.destroy');
});
