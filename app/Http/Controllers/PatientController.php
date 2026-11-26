<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Specialty;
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
        $services = Service::all();

        return view('patient.dashboard', compact(
            'upcomingAppointments',
            'pastAppointments',
            'specialties',
            'doctors',
            'services'
        ));
    }

    public function storeAppointment(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        Appointment::create([
            'patient_id' => auth()->id(),
            'doctor_id' => $validated['doctor_id'],
            'service_id' => $validated['service_id'] ?? null,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => 'pending',
        ]);


        return redirect()->route('patient.dashboard')->with('status', 'Вы успешно записаны на прием!');
    }

    public function cancelAppointment(Appointment $appointment)
    {
        if ($appointment->patient_id !== auth()->id()) {
            abort(403);
        }

        $appointment->update(['status' => 'cancelled']);

        return redirect()->route('patient.dashboard')->with('status', 'Запись отменена.');
    }
}
