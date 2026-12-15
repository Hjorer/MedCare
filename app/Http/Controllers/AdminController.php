<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Specialty;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
class AdminController extends Controller
{
    public function index(Request $request)
    {
        $rawMonths = Appointment::select('appointment_date')
            ->get()
            ->map(fn($a) => Carbon::parse($a->appointment_date)->format('Y-m'))
            ->unique()
            ->sortDesc()
            ->values();

        if ($rawMonths->isEmpty()) {
            $rawMonths = collect([now()->format('Y-m')]);
        }

        $availableMonths = $rawMonths->map(function ($ym) {
            return [
                'value' => $ym,
                'label' => mb_convert_case(
                    Carbon::createFromFormat('Y-m', $ym)->locale('ru')->translatedFormat('F Y'),
                    MB_CASE_TITLE,
                    'UTF-8'
                ),
            ];
        });

        $selectedMonth = $request->query('month');
        if (!$selectedMonth || !$rawMonths->contains($selectedMonth)) {
            $selectedMonth = $rawMonths->first();
        }

        $currentStart = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();
        $currentEnd = $currentStart->copy()->endOfMonth();

        $prevStart = $currentStart->copy()->subMonth()->startOfMonth();
        $prevEnd = $prevStart->copy()->endOfMonth();

        $totalPatients = User::where('role', 'patient')->count();
        $patientsThisMonth = User::where('role', 'patient')
            ->whereBetween('created_at', [$currentStart, $currentEnd])
            ->count();
        $patientsPrevMonth = User::where('role', 'patient')
            ->whereBetween('created_at', [$prevStart, $prevEnd])
            ->count();
        $patientsGrowth = $this->calcGrowthPercent($patientsThisMonth, $patientsPrevMonth);

        $todayVisits = Appointment::whereDate('appointment_date', today())->count();
        $monthVisits = Appointment::whereBetween('appointment_date', [$currentStart->toDateString(), $currentEnd->toDateString()])
            ->where('status', '!=', 'cancelled')
            ->count();
        $daysInMonth = max(1, $currentStart->daysInMonth);
        $avgPerDay = $monthVisits / $daysInMonth;
        $visitsGrowth = $avgPerDay > 0
            ? round((($todayVisits - $avgPerDay) / $avgPerDay) * 100, 1)
            : ($todayVisits > 0 ? 100.0 : 0.0);

        $monthlyRevenue = Appointment::whereBetween('appointment_date', [$currentStart->toDateString(), $currentEnd->toDateString()])
            ->whereIn('status', ['completed', 'scheduled', 'in_progress'])
            ->with('service')
            ->get()
            ->sum(fn($a) => $a->service->price ?? 0);

        $prevMonthlyRevenue = Appointment::whereBetween('appointment_date', [$prevStart->toDateString(), $prevEnd->toDateString()])
            ->whereIn('status', ['completed', 'scheduled', 'in_progress'])
            ->with('service')
            ->get()
            ->sum(fn($a) => $a->service->price ?? 0);

        $revenueGrowth = $this->calcGrowthPercent($monthlyRevenue, $prevMonthlyRevenue);

        $doctors = Doctor::with(['user', 'specialty'])->paginate(6, ['*'], 'doctors_page');
        $services = Service::with('specialty')->paginate(6, ['*'], 'services_page');
        $specialties = Specialty::all();
        $users = User::orderBy('id')->paginate(8, ['*'], 'users_page');

        return view('admin.dashboard', compact(
            'availableMonths',
            'selectedMonth',
            'totalPatients',
            'patientsGrowth',
            'todayVisits',
            'monthVisits',
            'visitsGrowth',
            'monthlyRevenue',
            'revenueGrowth',
            'doctors',
            'services',
            'specialties',
            'users'
        ));
    }

    private function calcGrowthPercent($current, $previous): float
    {
        if ($previous <= 0) {
            return $current > 0 ? 100.0 : 0.0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function auditLogs()
    {
        $recentUsers = User::orderByDesc('updated_at')->take(25)->get();
        return view('admin.audit', compact('recentUsers'));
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
                'message' => 'Услуга добавлена в прайс-лист',
                'service' => [
                    'id' => $service->id,
                    'name' => $service->name,
                    'price' => number_format($service->price, 0, ',', ' ') . ' ₽',
                    'price_raw' => $service->price,
                ],
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Новая услуга добавлена в прайс-лист.');
    }

    public function destroyService(Request $request, Service $service)
    {
        $service->delete();
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Услуга удалена']);
        }
        return redirect()->route('admin.dashboard')->with('status', 'Услуга удалена.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'required|in:admin,doctor,operator,patient',
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return response()->json(['message' => 'Нельзя снять права администратора с самого себя'], 422);
        }

        $user->update(['role' => $validated['role']]);

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Роль пользователя успешно обновлена']);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Роль пользователя успешно обновлена.');
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $service->update($validated);

        return response()->json([
            'message' => 'Услуга обновлена',
            'name' => $service->name,
            'price' => number_format($service->price, 0, ',', ' ') . ' ₽',
        ]);
    }
    public function exportReport(Request $request)
    {
        $ym = $request->query('month', now()->format('Y-m'));
        $start = Carbon::createFromFormat('Y-m', $ym)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $monthTitle = mb_convert_case(
            $start->locale('ru')->translatedFormat('F Y'),
            MB_CASE_TITLE,
            'UTF-8'
        );

        $appointments = Appointment::with(['patient', 'doctor.user', 'doctor.specialty', 'service'])
            ->whereBetween('appointment_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $totalSum = $appointments
            ->whereIn('status', ['completed', 'scheduled', 'in_progress'])
            ->sum(fn($a) => $a->service->price ?? 0);

        $statusMap = [
            'pending' => 'Ожидает',
            'scheduled' => 'Подтвержден',
            'in_progress' => 'Идет прием',
            'completed' => 'Завершен',
            'cancelled' => 'Отменен',
            'no_show' => 'Не явился',
        ];

        $fileName = "medcare_report_{$ym}.xls";

        return response()->streamDownload(function () use ($appointments, $monthTitle, $totalSum, $statusMap) {
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://w3.org">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"></head><body>';
            echo '<table border="1" cellspacing="0" cellpadding="6" style="border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt;">';
            echo '<tr><th colspan="8" style="background-color: #0284C7; color: #FFFFFF; font-size: 13pt; text-align: left;">Отчет клиники МедКеа за период: ' . e($monthTitle) . '</th></tr>';
            echo '<tr style="background-color: #F1F5F9; font-weight: bold;">';
            echo '<th>Дата</th><th>Время</th><th>Пациент</th><th>Врач</th><th>Специальность</th><th>Услуга</th><th>Стоимость (руб.)</th><th>Статус</th>';
            echo '</tr>';

            foreach ($appointments as $a) {
                $patient = $a->patient?->name ?? (($a->guest_name ?? 'Гость') . ' (Гость)');
                $doctor = $a->doctor?->user?->name ?? '—';
                $spec = $a->doctor?->specialty?->name ?? '—';
                $service = $a->service?->name ?? 'Консультация';
                $price = number_format((float) ($a->service?->price ?? 0), 2, ',', ' ');
                $status = $statusMap[$a->status] ?? $a->status;

                echo '<tr>';
                echo '<td>' . Carbon::parse($a->appointment_date)->format('d.m.Y') . '</td>';
                echo '<td>' . Carbon::parse($a->appointment_time)->format('H:i') . '</td>';
                echo '<td>' . e($patient) . '</td>';
                echo '<td>' . e($doctor) . '</td>';
                echo '<td>' . e($spec) . '</td>';
                echo '<td>' . e($service) . '</td>';
                echo '<td style="text-align: right;">' . $price . '</td>';
                echo '<td>' . e($status) . '</td>';
                echo '</tr>';
            }

            echo '<tr style="background-color: #ECFDF5; font-weight: bold;">';
            echo '<td colspan="6" style="text-align: right;">Итого выручка (активные и завершенные приемы):</td>';
            echo '<td style="text-align: right;">' . number_format((float) $totalSum, 2, ',', ' ') . ' ₽</td>';
            echo '<td>Всего записей: ' . $appointments->count() . '</td>';
            echo '</tr>';
            echo '</table></body></html>';
        }, $fileName, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
    public function storeDoctor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'specialty_id' => 'required|exists:specialties,id',
            'schedule' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $dir = storage_path('app/public/avatars');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('avatar');
            $filename = 'doc_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarPath = 'avatars/' . $filename;
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'avatar' => $avatarPath,
            'password' => Hash::make($validated['password']),
            'role' => 'doctor',
        ]);

        $doctor = Doctor::create([
            'user_id' => $user->id,
            'specialty_id' => $validated['specialty_id'],
            'schedule' => $validated['schedule'] ?? 'Пн-Пт, 09:00 - 17:00',
            'is_active' => true,
        ]);

        if ($request->wantsJson()) {
            $doctor->load('specialty');
            return response()->json([
                'message' => 'Специалист успешно добавлен',
                'doctor' => [
                    'id' => $doctor->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'specialty' => $doctor->specialty->name,
                    'specialty_id' => $doctor->specialty_id,
                    'schedule' => $doctor->schedule,
                    'gender' => $user->gender ?? '',
                    'birth_date' => $user->birth_date ? Carbon::parse($user->birth_date)->format('Y-m-d') : '',
                    'avatar_url' => $user->avatar_url ?? '',
                ],
            ]);
        }

        return redirect()->route('admin.dashboard')->with('status', 'Специалист успешно добавлен в штат клиники.');
    }

    public function destroyDoctor(Request $request, Doctor $doctor)
    {
        $user = $doctor->user;
        $userId = $doctor->user_id;
        $doctor->delete();
        if ($user) {
            if ($user->avatar) {
                $fullPath = storage_path('app/public/' . ltrim($user->avatar, '/'));
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
            }
            $user->delete();
        }
        if ($request->wantsJson()) {
            return response()->json(['message' => 'Врач и его профиль удалены', 'user_id' => $userId]);
        }
        return redirect()->route('admin.dashboard')->with('status', 'Врач удален.');
    }

    public function updateDoctor(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty_id' => 'required|exists:specialties,id',
            'schedule' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        $user = $doctor->user;
        $avatarPath = $user->avatar;

        if ((string) $request->input('remove_avatar') === '1') {
            if ($avatarPath) {
                $fullOld = storage_path('app/public/' . ltrim($avatarPath, '/'));
                if (File::exists($fullOld)) {
                    File::delete($fullOld);
                }
            }
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            $dir = storage_path('app/public/avatars');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($avatarPath) {
                $fullOld = storage_path('app/public/' . ltrim($avatarPath, '/'));
                if (File::exists($fullOld)) {
                    File::delete($fullOld);
                }
            }
            $file = $request->file('avatar');
            $filename = 'user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarPath = 'avatars/' . $filename;
        }

        $user->forceFill([
            'name' => $validated['name'],
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'avatar' => $avatarPath,
        ])->save();

        $doctor->update([
            'specialty_id' => $validated['specialty_id'],
            'schedule' => $validated['schedule'] ?? $doctor->schedule,
        ]);

        $doctor->load('specialty');
        $user->refresh();

        return response()->json([
            'message' => 'Данные врача обновлены',
            'name' => $user->name,
            'specialty' => $doctor->specialty->name,
            'specialty_id' => $doctor->specialty_id,
            'schedule' => $doctor->schedule,
            'gender' => $user->gender ?? '',
            'birth_date' => $user->birth_date ? Carbon::parse($user->birth_date)->format('Y-m-d') : '',
            'avatar_url' => $user->avatar_url ?? '',
        ]);
    }

    public function updateUserDetails(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,doctor,operator,patient',
            'gender' => 'nullable|in:male,female',
            'birth_date' => 'nullable|date|before_or_equal:today',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:3072',
        ]);

        if ($user->id === auth()->id() && $validated['role'] !== 'admin') {
            return response()->json(['message' => 'Нельзя изменить собственную роль администратора'], 422);
        }

        $avatarPath = $user->avatar;

        if ((string) $request->input('remove_avatar') === '1') {
            if ($avatarPath) {
                $fullOld = storage_path('app/public/' . ltrim($avatarPath, '/'));
                if (File::exists($fullOld)) {
                    File::delete($fullOld);
                }
            }
            $avatarPath = null;
        }

        if ($request->hasFile('avatar')) {
            $dir = storage_path('app/public/avatars');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            if ($avatarPath) {
                $fullOld = storage_path('app/public/' . ltrim($avatarPath, '/'));
                if (File::exists($fullOld)) {
                    File::delete($fullOld);
                }
            }
            $file = $request->file('avatar');
            $filename = 'user_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $avatarPath = 'avatars/' . $filename;
        }

        $user->forceFill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'avatar' => $avatarPath,
        ])->save();

        $user->refresh();

        return response()->json([
            'message' => 'Данные пользователя сохранены',
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'gender' => $user->gender ?? '',
            'birth_date' => $user->birth_date ? Carbon::parse($user->birth_date)->format('Y-m-d') : '',
            'avatar_url' => $user->avatar_url ?? '',
        ]);
    }

    public function destroyUser(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return response()->json(['message' => 'Нельзя удалить свою учетную запись'], 422);
        }

        if ($user->doctorProfile) {
            $user->doctorProfile->delete();
        }
        if ($user->avatar) {
            $fullPath = storage_path('app/public/' . ltrim($user->avatar, '/'));
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
        $user->delete();

        return response()->json(['message' => 'Пользователь успешно удален']);
    }
}
