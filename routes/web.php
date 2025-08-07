<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SettingController;

Route::get('/', function () {
    return view('welcome');
});

// Test Mail Route
Route::get('/test-mail', function () {
    Mail::raw('This is a test email from Laravel.', function ($message) {
        $message->to('nurajlaanadirah1302@gmail.com')
                ->subject('Test Email from Laravel');
    });

    return 'Test email sent!';
});

// Dashboard
Route::get('/dashboard', [PaymentController::class, 'index'])->name('dashboard');

// Payments
Route::get('/payments/create', [PaymentController::class, 'create'])->name('payments.create');
Route::post('/payments/store', [PaymentController::class, 'store'])->name('payments.store');
Route::get('/payments/{id}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
Route::put('/payments/{id}/update', [PaymentController::class, 'update'])->name('payments.update');
Route::delete('/payments/{id}/delete', [PaymentController::class, 'destroy'])->name('payments.destroy');

// Settings
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
Route::get('/settings/{id}/edit', [SettingController::class, 'edit'])->name('settings.edit');
Route::post('/settings/{id}/update', [SettingController::class, 'update'])->name('settings.update');
