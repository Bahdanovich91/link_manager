<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\LinkStatsController;
use App\Http\Controllers\RedirectController;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('links.index')
        : redirect('/admin/login');
});

Route::get('/{short_code}', [RedirectController::class, 'handle'])
    ->where([
        'short_code' => '[a-zA-Z0-9]{6,10}'
    ])
    ->name('redirect');

require __DIR__.'/auth.php';
