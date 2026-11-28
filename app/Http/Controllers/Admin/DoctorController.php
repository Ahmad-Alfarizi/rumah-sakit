<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Polyclinic;
use App\Models\Specialization;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with(['specialization', 'polyclinic'])->latest()->paginate(15);

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $specializations = Specialization::orderBy('name')->get();
        $polyclinics = Polyclinic::orderBy('name')->get();

        return view('admin.doctors.create', compact('specializations', 'polyclinics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization_id' => 'nullable|exists:specializations,id',
            'polyclinic_id' => 'nullable|exists:polyclinics,id',
            'specialty' => 'required|string|max:255',
            'profile' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('doctors', 'public');
        }

        $validated['slug'] = Str::slug($validated['name']).'-'.uniqid();
        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);

        Doctor::create($validated);

        return redirect()->route('admin.doctors.index')->with('success', 'Dokter ditambahkan.');
    }

    public function edit(Doctor $doctor)
    {
        $specializations = Specialization::orderBy('name')->get();
        $polyclinics = Polyclinic::orderBy('name')->get();

        return view('admin.doctors.edit', compact('doctor', 'specializations', 'polyclinics'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialization_id' => 'nullable|exists:specializations,id',
            'polyclinic_id' => 'nullable|exists:polyclinics,id',
            'specialty' => 'required|string|max:255',
            'profile' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('doctors', 'public');
        }

        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);

        $doctor->update($validated);

        return redirect()->route('admin.doctors.index')->with('success', 'Dokter diperbarui.');
    }

    public function destroy(Doctor $doctor)
    {
        $doctor->delete();

        return redirect()->route('admin.doctors.index')->with('success', 'Dokter dihapus.');
    }
}
