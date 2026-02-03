<?php

use Illuminate\Support\Facades\Route;
use App\Modules\PHP\Controllers\PhpVersionController;
use App\Modules\PHP\Controllers\ExtensionController;

Route::prefix('php')->name('php.')->group(function () {
    // Version Management
    Route::get('versions', [PhpVersionController::class, 'index'])->name('versions.index');
    Route::post('versions/install', [PhpVersionController::class, 'install'])->name('versions.install');
    
    // Extension Management
    Route::get('extensions', [ExtensionController::class, 'index'])->name('extensions.index');
    Route::post('extensions/toggle', [ExtensionController::class, 'toggle'])->name('extensions.toggle');
});
