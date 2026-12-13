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

        $appointments = $doctor
            ? Appointment::with(['patient', 'service'])
                ->where('doctor_id', $doctor->id)
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->get()
            : collect();

        $selectedId = $request->query('appointment_id');
        $currentAppointment = $selectedId
            ? $appointments->where('id', $selectedId)->first()
            : ($appointments->where('status', 'in_progress')->first() ?? $appointments->where('status', 'scheduled')->first());

        $patients = User::where('role', 'patient')->get();
        $services = $doctor ? Service::where('specialty_id', $doctor->specialty_id)->get() : Service::all();

        return view('doctor.dashboard', compact('doctor', 'appointments', 'currentAppointment', 'patients', 'services'));
    }

    public function storeAppointment(Request $request)
    {
        $doctor = auth()->user()->doctorProfile;
        if (! $doctor) {
            abort(403);
        }

        $validated = $request->validate([
            'patient_id' => 'required|exists:users,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        Appointment::create([
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $doctor->id,
            'service_id' => $validated['service_id'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'scheduled',
        ]);

        return redirect()->route('doctor.dashboard')->with('status', 'Повторная запись добавлена в ваше расписание.');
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
            'status' => $validated['status'] ?? $appointment->status,
            'diagnosis' => $request->has('diagnosis') ? $validated['diagnosis'] : $appointment->diagnosis,
            'notes' => $request->has('notes') ? $validated['notes'] : $appointment->notes,
        ]);

        return redirect()->route('doctor.dashboard', ['appointment_id' => $appointment->id])->with('status', 'Данные приема сохранены.');
    }
}
