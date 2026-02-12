<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecordingController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\VideoController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/live-feed/{camera}', [CameraController::class, 'live'])->name('camera.live');
    Route::get('/videos', [CameraController::class, 'videos'])->name('videos');
    Route::post('/cameras', [CameraController::class, 'store'])->name('camera.store');
    Route::post('/cameras/{camera}/record', [RecordingController::class, 'record'])->name('cameras.record');

    Route::put('/cameras/{camera}', [CameraController::class, 'update'])->name('camera.update');
    Route::delete('/cameras/{camera}', [CameraController::class, 'destroy'])->name('camera.destroy');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.store');

    Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/record/{camera}', [App\Http\Controllers\CameraController::class, 'startRecording'])
    ->middleware(['auth'])
    ->name('cameras.record');

});

require __DIR__.'/auth.php';
