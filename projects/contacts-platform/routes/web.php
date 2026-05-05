<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('welcome');
});

Route::group([
    'prefix' => 'contacts',
    'as' => 'contacts.',
], function () {

    Route::get('/', [ContactController::class, 'index'])
        ->name('index');

    Route::get('/create', [ContactController::class, 'create'])
        ->name('create');

    Route::get('/{contactId}', [ContactController::class, 'show'])
        ->name('show');

    Route::post('/', [ContactController::class, 'store'])
        ->name('store');

    Route::get('/{contactId}/edit', [ContactController::class, 'edit'])
        ->name('edit');

    Route::put('/{contactId}', [ContactController::class, 'update'])
        ->name('update');

    Route::get('/{contactId}/delete', [ContactController::class, 'delete'])
        ->name('delete');

    Route::delete('/{contactId}', [ContactController::class, 'destroy'])
        ->name('destroy');

});
