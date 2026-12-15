<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicClinicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicClinicController::class, 'home'])->name('home');
Route::get('/doctors', [PublicClinicController::class, 'doctors'])->name('doctors.index');
Route::get('/specialties', [PublicClinicController::class, 'specialties'])->name('specialties.index');
Route::post('/guest-booking', [PublicClinicController::class, 'guestBooking'])->name('guest.booking');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'doctor' => redirect()->route('doctor.dashboard'),
        'operator' => redirect()->route('operator.dashboard'),
        default => redirect()->route('patient.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::prefix('chat')->name('chat.')->group(function () {
    Route::get('/messages', [ChatController::class, 'fetch'])->name('fetch');
    Route::post('/send', [ChatController::class, 'sendGuest'])->name('send');
});

Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'index'])->name('dashboard');
    Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
});

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
    Route::get('/records', [DoctorController::class, 'records'])->name('records');
    Route::post('/appointments', [DoctorController::class, 'storeAppointment'])->name('appointments.store');
    Route::patch('/appointments/{appointment}', [DoctorController::class, 'updateVisit'])->name('appointments.update');
});

Route::middleware(['auth', 'role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorController::class, 'index'])->name('dashboard');
    Route::post('/appointments', [OperatorController::class, 'store'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/confirm', [OperatorController::class, 'confirm'])->name('appointments.confirm');
    Route::delete('/appointments/{appointment}', [OperatorController::class, 'destroy'])->name('appointments.destroy');

    Route::get('/chat', [OperatorController::class, 'chat'])->name('chat');
    Route::get('/chat/session/{sessionId}', [ChatController::class, 'fetchSession'])->name('chat.session');
    Route::post('/chat/reply', [ChatController::class, 'replyOperator'])->name('chat.reply');
    Route::delete('/chat/{sessionId}', [ChatController::class, 'destroySession'])->name('chat.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/audit-logs', [AdminController::class, 'auditLogs'])->name('audit');
    Route::get('/export', [AdminController::class, 'exportReport'])->name('export');

    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
    Route::post('/doctors/{doctor}/update', [AdminController::class, 'updateDoctor'])->name('doctors.update');
    Route::delete('/doctors/{doctor}', [AdminController::class, 'destroyDoctor'])->name('doctors.destroy');

    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::patch('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [AdminController::class, 'destroyService'])->name('services.destroy');

    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::post('/users/{user}/details', [AdminController::class, 'updateUserDetails'])->name('users.details');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});

Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::post('/update', [ProfileController::class, 'update'])->name('update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
});

require __DIR__ . '/auth.php';
