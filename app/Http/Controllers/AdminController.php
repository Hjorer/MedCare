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
        $users = User::orderByDesc('id')->get();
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
            'experience_years' => 'nullable|integer|min:0',
            'room' => 'nullable|string|max:100',
            'schedule' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'specialty_id' => $validated['specialty_id'],
            'experience_years' => $validated['experience_years'] ?? 5,
            'room' => $validated['room'] ?? 'Кабинет 101',
            'schedule' => $validated['schedule'] ?? 'Пн–Пт, 09:00–17:00',
            'is_active' => true,
        ]);
        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Врач и пользователь добавлены',
                'doctor' => [
                    'id' => $doctor->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'specialty_id' => $doctor->specialty_id,
                    'specialty' => $doctor->specialty->name,
                    'schedule' => $doctor->schedule,
                ],
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ]);
        }
        return redirect()->route('admin.dashboard')->with('status', 'Врач добавлен.');
    }

    public function destroyDoctor(Request $request, Doctor $doctor)
    {
        $userId = $doctor->user_id;
        $doctor->user()->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Врач и его учетная запись удалены',
                'user_id' => $userId,
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Врач удален.');
    }


    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'specialty_id' => 'required|exists:specialties,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $service = Service::create($validated);
        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Услуга добавлена в прайс',
                'service' => [
                    'id' => $service->id,
                    'name' => $service->name,
                    'price_raw' => (int) $service->price,
                    'price' => number_format($service->price, 0, ',', ' ') . ' ₽',
                ],
            ]);
        }
        return redirect()->route('admin.dashboard')->with('status', 'Услуга добавлена.');
    }

    public function destroyService(Request $request, Service $service)
    {
        $service->delete();
        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Услуга удалена']);
        }
        return redirect()->route('admin.dashboard')->with('status', 'Услуга удалена.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:patient,doctor,operator,admin',
        ]);

        $user->update(['role' => $validated['role']]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return response()->json(['ok' => false, 'message' => 'Нельзя снять роль администратора с самого себя'], 422);
        }
        return redirect()->route('admin.dashboard')->with('status', 'Роль пользователя обновлена.');
    }
    public function updateDoctor(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty_id' => 'required|exists:specialties,id',
            'schedule' => 'required|string|max:100',
        ]);

        $doctor->user->update(['name' => $validated['name']]);
        $doctor->update([
            'specialty_id' => $validated['specialty_id'],
            'schedule' => $validated['schedule'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Данные врача обновлены',
                'name' => $doctor->user->name,
                'specialty' => $doctor->specialty->name,
                'schedule' => $doctor->schedule,
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Данные врача обновлены.');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $service->update($validated);

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Услуга обновлена',
                'name' => $service->name,
                'price' => number_format($service->price, 0, ',', ' ') . ' ₽',
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Услуга обновлена.');
    }
    public function updateUserDetails(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:patient,doctor,operator,admin',
        ]);

        $user->update($validated);
        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return response()->json(['ok' => false, 'message' => 'Нельзя снять роль администратора с самого себя'], 422);
        }
        return response()->json([
            'ok' => true,
            'message' => 'Профиль пользователя обновлен',
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ]);

    }
    public function destroyUser(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['ok' => false, 'message' => 'Нельзя удалить свою учетную запись'], 422);
        }

        $user->delete();

        return response()->json([
            'ok' => true,
            'message' => 'Пользователь удален',
        ]);
    }


}
