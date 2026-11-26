<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctorProfile;

        $appointments = $doctor
            ? Appointment::with(['patient', 'service'])
                ->where('doctor_id', $doctor->id)
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->get()
            : collect();

        $currentAppointment = $appointments->where('status', 'in_progress')->first()
            ?? $appointments->where('status', 'scheduled')->first();

        return view('doctor.dashboard', compact('doctor', 'appointments', 'currentAppointment'));
    }

    public function updateVisit(Request $request, Appointment $appointment)
    {
        $doctor = auth()->user()->doctorProfile;

        if (! $doctor || $appointment->doctor_id !== $doctor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'nullable|in:scheduled,in_progress,completed,no_show',
            'diagnosis' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $appointment->update([
            'status' => $validated['status'] ?? 'completed',
            'diagnosis' => $validated['diagnosis'] ?? $appointment->diagnosis,
            'notes' => $validated['notes'] ?? $appointment->notes,
        ]);

        return redirect()->route('doctor.dashboard')->with('status', 'Данные приема обновлены.');
    }
}
