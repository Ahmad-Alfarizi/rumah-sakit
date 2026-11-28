<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Polyclinic;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function create()
    {
        $polyclinics = Polyclinic::orderBy('name')->get();
        $doctors = Doctor::where('is_published', true)->orderBy('name')->get();

        return view('public.appointments.create', compact('polyclinics', 'doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:laki-laki,perempuan',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string|max:500',
            'polyclinic_id' => 'required|exists:polyclinics,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'requested_period' => 'nullable|string|max:50',
            'complaint' => 'nullable|string|max:1000',
        ]);

        $patient = Patient::create([
            'name' => $validated['name'],
            'identity_number' => $validated['identity_number'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'polyclinic_id' => $validated['polyclinic_id'],
            'doctor_id' => $validated['doctor_id'] ?? null,
            'visit_date' => $validated['visit_date'],
            'requested_period' => $validated['requested_period'] ?? null,
            'complaint' => $validated['complaint'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('appointments.success', $appointment);
    }

    public function success(Appointment $appointment)
    {
        $appointment->load(['patient', 'polyclinic', 'doctor']);

        return view('public.appointments.success', compact('appointment'));
    }
}
