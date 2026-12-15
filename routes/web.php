<?php
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Doctor;
use App\Models\Service;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\Auth\SocialAuthController;

Route::get('/', function () {
    $doctors = Doctor::with(['user', 'specialty'])->where('is_active', true)->get();
    $services = Service::all();
    return view('welcome', compact('doctors', 'services'));
});

Route::post('/guest-booking', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'guest_name' => 'required|string|max:255',
        'guest_phone' => 'required|string|max:50',
        'doctor_id' => 'required|exists:doctors,id',
        'service_id' => 'nullable|exists:services,id',
        'appointment_date' => 'required|date',
        'appointment_time' => 'required',
    ]);

    \App\Models\Appointment::create([
        'guest_name' => $validated['guest_name'],
        'guest_phone' => $validated['guest_phone'],
        'doctor_id' => $validated['doctor_id'],
        'service_id' => $validated['service_id'] ?? null,
        'appointment_date' => $validated['appointment_date'],
        'appointment_time' => $validated['appointment_time'],
        'status' => 'pending',
    ]);

    return redirect('/')->with('status', 'Заявка принята! Оператор клиники свяжется с вами для подтверждения.');
})->name('guest.booking');

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'doctor' => redirect()->route('doctor.dashboard'),
        'operator' => redirect()->route('operator.dashboard'),
        default => redirect()->route('patient.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientController::class, 'index'])->name('dashboard');
    Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
    Route::patch('/appointments/{appointment}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
});

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');
    Route::post('/appointments', [DoctorController::class, 'storeAppointment'])->name('appointments.store');
    Route::patch('/appointments/{appointment}', [DoctorController::class, 'updateVisit'])->name('appointments.update');
    Route::get('/records', [DoctorController::class, 'records'])->name('records');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::post('/doctors', [AdminController::class, 'storeDoctor'])->name('doctors.store');
    Route::delete('/doctors/{doctor}', [AdminController::class, 'destroyDoctor'])->name('doctors.destroy');
    Route::post('/services', [AdminController::class, 'storeService'])->name('services.store');
    Route::delete('/services/{service}', [AdminController::class, 'destroyService'])->name('services.destroy');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::patch('/doctors/{doctor}', [AdminController::class, 'updateDoctor'])->name('doctors.update');
    Route::patch('/services/{service}', [AdminController::class, 'updateService'])->name('services.update');
    Route::patch('/users/{user}/details', [AdminController::class, 'updateUserDetails'])->name('users.details');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:operator'])->prefix('operator')->name('operator.')->group(function () {
    Route::get('/dashboard', [OperatorController::class, 'index'])->name('dashboard');
    Route::post('/appointments', [OperatorController::class, 'store'])->name('appointments.store');
    Route::delete('/appointments/{appointment}', [OperatorController::class, 'destroy'])->name('appointments.destroy');
    Route::patch('/appointments/{appointment}/confirm', [OperatorController::class, 'confirm'])->name('appointments.confirm');
    Route::get('/chat', [OperatorController::class, 'chat'])->name('chat');

});

Route::get('/chat/messages', [ChatController::class, 'fetch'])->name('chat.fetch');
Route::post('/chat/send', [ChatController::class, 'sendGuest'])->name('chat.send');
Route::post('/operator/chat/reply', [ChatController::class, 'replyOperator'])->middleware(['auth', 'role:operator'])->name('operator.chat.reply');

Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('social.callback');
Route::delete('/operator/chat/{sessionId}', [ChatController::class, 'destroySession'])->middleware(['auth', 'role:operator'])->name('operator.chat.destroy');
Route::post('/operator/chat/{sessionId}', [ChatController::class, 'destroySession'])
    ->middleware(['auth', 'role:operator'])
    ->name('operator.chat.destroy');
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    Route::patch('/profile', function (\Illuminate\Http\Request $request) {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                \Illuminate\Validation\Rule::unique('users')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'user' => $user]);
        }

        return back()->with('status', 'Профиль обновлён.');
    })->name('profile.update');
});

require __DIR__ . '/auth.php';
