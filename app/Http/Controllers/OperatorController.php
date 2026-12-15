<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class OperatorController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['patient', 'doctor.user', 'doctor.specialty', 'service'])
            ->orderByDesc('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10);

        $patients = User::where('role', 'patient')->get();
        $doctors = Doctor::with(['user', 'specialty'])->where('is_active', true)->get();
        $services = Service::all();
        $chats = \App\Models\ChatMessage::orderBy('id')->get()->groupBy('session_id');

        return view('operator.dashboard', compact('appointments', 'patients', 'doctors', 'services', 'chats'));
    }
        public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $isBusy = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
            ->exists();

        if ($isBusy) {
            $msg = 'Это время у выбранного врача уже занято.';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg, 'errors' => ['appointment_time' => [$msg]]], 422);
            }
            return back()->withErrors(['appointment_time' => $msg]);
        }

        Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'],
            'service_id' => $validated['service_id'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'scheduled',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Пациент успешно записан на прием.']);
        }

        return redirect()->route('operator.dashboard')->with('status', 'Пациент успешно записан на прием.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()->route('operator.dashboard')->with('status', 'Запись удалена из расписания.');
    }
    public function confirm(Appointment $appointment)
    {
        $appointment->update(['status' => 'scheduled']);
        return redirect()->route('operator.dashboard')->with('status', 'Запись подтверждена.');
    }
    public function chat(Request $request)
    {
        $chats = \App\Models\ChatMessage::orderBy('id')->get()->groupBy('session_id');
        $activeSession = $request->query('session') ?? $chats->keys()->first();
        $activeMessages = $activeSession ? ($chats[$activeSession] ?? collect()) : collect();

        return view('operator.chat', compact('chats', 'activeSession', 'activeMessages'));
    }
}
