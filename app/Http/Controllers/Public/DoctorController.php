<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::where('is_published', true)
            ->with(['specialization', 'polyclinic', 'schedules'])
            ->orderBy('name')
            ->paginate(12);

        return view('public.doctors.index', compact('doctors'));
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['specialization', 'polyclinic', 'schedules.polyclinic']);

        return view('public.doctors.show', compact('doctor'));
    }
}
