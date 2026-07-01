<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('registry.index');
});

Route::get('/scan/{id}', [App\Http\Controllers\ScanController::class, 'process'])->name('scan.process');

Route::get('/registry', [App\Http\Controllers\RegistryController::class, 'index'])->name('registry.index');
Route::get('/api/intel', [App\Http\Controllers\RegistryController::class, 'getIntel'])->name('api.intel');
Route::get('/history', [App\Http\Controllers\RegistryController::class, 'history'])->name('registry.history');
Route::get('/awards', [App\Http\Controllers\RegistryController::class, 'awards'])->name('registry.awards');
Route::get('/registry/{id}', [App\Http\Controllers\RegistryController::class, 'show'])->name('registry.show');
Route::post('/registry/{id}/commend', [App\Http\Controllers\RegistryController::class, 'commendDroid'])->name('registry.commend');
Route::get('/proxy-image', [App\Http\Controllers\RegistryController::class, 'proxyImage'])->name('proxy.image');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', function () {
        return view('auth.profile');
    })->name('profile.show');

    Route::delete('/profile', [App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.delete');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/stats', [App\Http\Controllers\AdminController::class, 'index'])->name('stats');
        Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('users');
        Route::post('/users/{id}/toggle-admin', [App\Http\Controllers\AdminController::class, 'toggleAdmin'])->name('users.toggle-admin');
        Route::get('/events/{event}', [App\Http\Controllers\AdminController::class, 'eventReport'])->name('events.show');
    });
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::post('/login/quick', [App\Http\Controllers\Auth\LoginController::class, 'quick'])->name('login.quick');

Route::get('/privacy', [App\Http\Controllers\LegalController::class, 'privacy'])->name('privacy');
Route::get('/gdpr', [App\Http\Controllers\LegalController::class, 'gdpr'])->name('gdpr');
Route::get('/help', function () {
    return view('help');
})->name('help');

Route::prefix('docs')->name('docs.')->group(function () {
    Route::get('/', function () {
        return view('docs.index');
    })->name('index');
    Route::get('/hunters', function () {
        return view('docs.hunters');
    })->name('hunters');
    Route::get('/builders', function () {
        return view('docs.builders');
    })->name('builders');
});

Route::get('/lang/{locale}', [App\Http\Controllers\LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/auth/redirect/{provider}', [App\Http\Controllers\Auth\SocialController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/callback/{provider}', [App\Http\Controllers\Auth\SocialController::class, 'callback'])->name('social.callback');
