<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Specialty;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicClinicController extends Controller
{
    public function home()
    {
        $doctors = Doctor::with(['user', 'specialty'])->where('is_active', true)->get();
        $services = Service::all();
        return view('welcome', compact('doctors', 'services'));
    }

    public function doctors()
    {
        $doctors = Doctor::with(['user', 'specialty'])->where('is_active', true)->get();
        $specialties = Specialty::all();
        return view('doctors.index', compact('doctors', 'specialties'));
    }

    public function specialties()
    {
        $specialties = Specialty::with([
            'doctors' => function ($q) {
                $q->where('is_active', true)->with('user', 'specialty');
            }
        ])->get();
        return view('specialties.index', compact('specialties'));
    }

    public function guestBooking(Request $request)
    {
        $validated = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_phone' => 'required|string|max:50',
            'doctor_id' => 'required|exists:doctors,id',
            'service_id' => 'nullable|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
        ]);

        $normalizedDate = Carbon::parse($validated['appointment_date'])->format('Y-m-d');
        $normalizedTime = Carbon::parse($validated['appointment_time'])->format('H:i:s');
        $shortTime = substr($normalizedTime, 0, 5);

        $isBusy = Appointment::where('doctor_id', (int) $validated['doctor_id'])
            ->where('appointment_date', $normalizedDate)
            ->where('appointment_time', 'like', $shortTime . '%')
            ->whereIn('status', ['pending', 'scheduled', 'in_progress'])
            ->exists();

        if ($isBusy) {
            $msg = "Время {$shortTime} на {$normalizedDate} у выбранного врача уже занято.";
            if ($request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => $msg, 'errors' => ['appointment_time' => [$msg]]], 422);
            }
            return back()->withErrors(['appointment_time' => $msg]);
        }

        Appointment::create([
            'guest_name' => $validated['guest_name'],
            'guest_phone' => $validated['guest_phone'],
            'doctor_id' => $validated['doctor_id'],
            'service_id' => $validated['service_id'] ?? null,
            'appointment_date' => $normalizedDate,
            'appointment_time' => $normalizedTime,
            'status' => 'pending',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'message' => 'Заявка принята! Оператор свяжется с вами.']);
        }

        return redirect('/')->with('status', 'Заявка принята! Оператор клиники свяжется с вами для подтверждения.');
    }
}
