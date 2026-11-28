<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'polyclinic', 'doctor']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
        }

        $appointments = $query->latest()->paginate(15);

        return view('admin.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'polyclinic', 'doctor', 'handler']);

        return view('admin.appointments.show', compact('appointment'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,rejected,completed,cancelled',
            'administrative_note' => 'nullable|string|max:1000',
        ]);

        $appointment->update([
            'status' => $validated['status'],
            'administrative_note' => $validated['administrative_note'] ?? $appointment->administrative_note,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        return redirect()->route('admin.appointments.show', $appointment)->with('success', 'Status diperbarui.');
    }
}
