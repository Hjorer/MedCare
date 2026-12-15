<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $doctor = auth()->user()->doctorProfile;

        $allAppointments = $doctor
            ? Appointment::with(['patient', 'service'])
                ->where('doctor_id', $doctor->id)
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->get()
            : collect();

        $appointments = $allAppointments->whereIn('status', ['scheduled', 'in_progress'])->values();
        $completedAppointments = $allAppointments->whereIn('status', ['completed', 'no_show'])->values();

        $selectedId = $request->query('appointment_id');
        $currentAppointment = $selectedId
            ? $appointments->where('id', $selectedId)->first()
            : ($appointments->where('status', 'in_progress')->first() ?? $appointments->first());

        $patients = User::where('role', 'patient')->get();
        $services = $doctor ? Service::where('specialty_id', $doctor->specialty_id)->get() : Service::all();

        return view('doctor.dashboard', compact('doctor', 'appointments', 'completedAppointments', 'currentAppointment', 'patients', 'services'));
    }

    public function storeAppointment(Request $request)
    {
        $doctor = auth()->user()->doctorProfile;
        if (!$doctor) {
            abort(403);
        }

        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $isBusy = Appointment::where('doctor_id', $doctor->id)
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
            ->exists();

        if ($isBusy) {
            $msg = 'У вас уже есть запись на это время.';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg, 'errors' => ['appointment_time' => [$msg]]], 422);
            }
            return back()->withErrors(['appointment_time' => $msg]);
        }

        Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $doctor->id,
            'service_id' => $validated['service_id'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'scheduled',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Повторная запись добавлена.']);
        }

        return redirect()->route('doctor.dashboard')->with('status', 'Повторная запись добавлена в ваше расписание.');
    }


    public function updateVisit(Request $request, Appointment $appointment)
    {
        $doctor = auth()->user()->doctorProfile;

        if (!$doctor || $appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'nullable|in:scheduled,in_progress,completed,no_show',
            'diagnosis' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $appointment->update([
            'status' => $validated['status'] ?? $appointment->status,
            'diagnosis' => $request->has('diagnosis') ? $validated['diagnosis'] : $appointment->diagnosis,
            'notes' => $request->has('notes') ? $validated['notes'] : $appointment->notes,
        ]);

        if ($request->wantsJson()) {
            $next = Appointment::with(['patient', 'service'])
                ->where('doctor_id', $doctor->id)
                ->whereIn('status', ['scheduled', 'in_progress'])
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->first();

            return response()->json([
                'ok' => true,
                'message' => $appointment->status === 'completed' ? 'Прием завершен и перенесен в карты пациентов' : 'Статус визита обновлен',
                'status' => $appointment->status,
                'visit' => [
                    'id' => $appointment->id,
                    'patient' => $appointment->patient?->name ?? ($appointment->guest_name . ' (Гость)'),
                    'date' => \Carbon\Carbon::parse($appointment->appointment_date)->format('d.m.Y'),
                    'service' => $appointment->service->name ?? 'Консультация',
                    'diagnosis' => $appointment->diagnosis ?? 'Диагноз не указан',
                    'notes' => $appointment->notes ?? 'Заметки отсутствуют.',
                ],
                'next' => $next ? [
                    'id' => $next->id,
                    'patient' => $next->patient?->name ?? ($next->guest_name . ' (Гость)'),
                    'date' => \Carbon\Carbon::parse($next->appointment_date)->format('d.m.Y'),
                    'status' => $next->status,
                    'diagnosis' => $next->diagnosis ?? '',
                    'notes' => $next->notes ?? '',
                    'update_url' => route('doctor.appointments.update', $next),
                ] : null,
            ]);
        }

        return redirect()->route('doctor.dashboard')->with('status', 'Данные приема сохранены.');
    }
    public function records()
    {
        $doctor = auth()->user()->doctorProfile;
        $completedAppointments = $doctor
            ? Appointment::with(['patient', 'service'])
                ->where('doctor_id', $doctor->id)
                ->whereIn('status', ['completed', 'no_show'])
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_time')
                ->get()
            : collect();

        return view('doctor.records', compact('doctor', 'completedAppointments'));
    }
}
