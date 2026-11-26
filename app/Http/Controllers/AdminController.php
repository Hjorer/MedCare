<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Specialty;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $totalPatients = User::where('role', 'patient')->count();
        $todayVisits = Appointment::whereDate('appointment_date', today())->count();
        $monthlyRevenue = Appointment::where('appointments.status', 'completed')
            ->join('services', 'appointments.service_id', '=', 'services.id')
            ->sum('services.price');

        $doctors = Doctor::with(['user', 'specialty'])->paginate(5, ['*'], 'doctors_page');
        $services = Service::with('specialty')->paginate(5, ['*'], 'services_page');
        $users = User::paginate(5, ['*'], 'users_page');
        $specialties = Specialty::all();

        return view('admin.dashboard', compact(
            'totalPatients',
            'todayVisits',
            'monthlyRevenue',
            'doctors',
            'services',
            'users',
            'specialties'
        ));
    }

    public function storeDoctor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'specialty_id' => 'required|exists:specialties,id',
            'experience_years' => 'required|integer|min:0',
            'room' => 'nullable|string|max:100',
            'schedule' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        Doctor::create([
            'user_id' => $user->id,
            'specialty_id' => $validated['specialty_id'],
            'experience_years' => $validated['experience_years'],
            'room' => $validated['room'] ?? 'Кабинет 101',
            'schedule' => $validated['schedule'] ?? 'Пн–Пт, 09:00–17:00',
            'is_active' => true,
        ]);

        return redirect()->route('admin.dashboard')->with('status', 'Врач добавлен.');
    }

    public function destroyDoctor(Doctor $doctor)
    {
        $doctor->user()->delete();
        return redirect()->route('admin.dashboard')->with('status', 'Врач удален.');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'specialty_id' => 'required|exists:specialties,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        Service::create($validated);

        return redirect()->route('admin.dashboard')->with('status', 'Услуга добавлена.');
    }

    public function destroyService(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.dashboard')->with('status', 'Услуга удалена.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:patient,doctor,operator,admin',
        ]);

        $user->update(['role' => $validated['role']]);

        return redirect()->route('admin.dashboard')->with('status', 'Роль пользователя обновлена.');
    }

}
