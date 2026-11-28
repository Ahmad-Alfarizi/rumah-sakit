<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Polyclinic;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = DoctorSchedule::with(['doctor', 'polyclinic'])->latest()->paginate(15);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $doctors = Doctor::orderBy('name')->get();
        $polyclinics = Polyclinic::orderBy('name')->get();

        return view('admin.schedules.create', compact('doctors', 'polyclinics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'polyclinic_id' => 'nullable|exists:polyclinics,id',
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'schedule_note' => 'nullable|string|max:255',
        ]);

        DoctorSchedule::create($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal ditambahkan.');
    }

    public function edit(DoctorSchedule $schedule)
    {
        $doctors = Doctor::orderBy('name')->get();
        $polyclinics = Polyclinic::orderBy('name')->get();

        return view('admin.schedules.edit', compact('schedule', 'doctors', 'polyclinics'));
    }

    public function update(Request $request, DoctorSchedule $schedule)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'polyclinic_id' => 'nullable|exists:polyclinics,id',
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'schedule_note' => 'nullable|string|max:255',
        ]);

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy(DoctorSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal dihapus.');
    }
}
