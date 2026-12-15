<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Specialty;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function index()
    {
        $upcomingAppointments = Appointment::with(['doctor.user', 'doctor.specialty', 'service'])
            ->where('patient_id', auth()->id())
            ->whereIn('status', ['pending', 'scheduled'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->get();

        $pastAppointments = Appointment::with(['doctor.user', 'service'])
            ->where('patient_id', auth()->id())
            ->where('status', '!=', 'scheduled')
            ->orderByDesc('appointment_date')
            ->paginate(5);

        $specialties = Specialty::all();
        $doctors = Doctor::with(['user', 'specialty'])->where('is_active', true)->get();
        $services = Service::with('specialty')->get();

        $bookedSlots = Appointment::whereIn('status', ['pending', 'scheduled', 'in_progress'])
            ->get()
            ->map(fn($a) => [
                'doctor_id' => (int) $a->doctor_id,
                'date' => Carbon::parse($a->appointment_date)->format('Y-m-d'),
                'time' => Carbon::parse($a->appointment_time)->format('H:i:s'),
            ])
            ->values();

        return view('patient.dashboard', compact(
            'upcomingAppointments',
            'pastAppointments',
            'specialties',
            'doctors',
            'services',
            'bookedSlots'
        ));
    }

    public function storeAppointment(Request $request)
    {
        if (auth()->user()?->role !== 'patient') {
            $msg = 'Записаться на приём могут только пациенты.';
            if ($request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 403);
            }
            return back()->withErrors(['role' => $msg]);
        }
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $normalizedTime = Carbon::parse($validated['appointment_time'])->format('H:i:s');
        $normalizedDate = Carbon::parse($validated['appointment_date'])->format('Y-m-d');

        $isBusy = Appointment::where('doctor_id', $validated['doctor_id'])
            ->whereDate('appointment_date', $normalizedDate)
            ->where('appointment_time', $normalizedTime)
            ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
            ->exists();

        if ($isBusy) {
            $msg = 'Это время у выбранного врача уже занято. Пожалуйста, выберите другое время.';
            if ($request->wantsJson()) {
                return response()->json(['message' => $msg, 'errors' => ['appointment_time' => [$msg]]], 422);
            }
            return back()->withErrors(['appointment_time' => $msg]);
        }

        Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $validated['doctor_id'],
            'service_id' => $validated['service_id'] ?? null,
            'appointment_date' => $normalizedDate,
            'appointment_time' => $normalizedTime,
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Вы успешно записаны на прием!']);
        }

        return redirect()->route('patient.dashboard')->with('status', 'Вы успешно записаны на прием!');
    }

    public function cancelAppointment(Request $request, Appointment $appointment)
    {
        if ($appointment->patient_id !== auth()->id()) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Запись отменена.']);
        }

        return redirect()->route('patient.dashboard')->with('status', 'Запись отменена.');
    }
}
