<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Polyclinic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PolyclinicController extends Controller
{
    public function index()
    {
        $polyclinics = Polyclinic::withCount('doctors')->latest()->paginate(15);

        return view('admin.polyclinics.index', compact('polyclinics'));
    }

    public function create()
    {
        return view('admin.polyclinics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['slug'] = Str::slug($validated['name']).'-'.uniqid();

        Polyclinic::create($validated);

        return redirect()->route('admin.polyclinics.index')->with('success', 'Poliklinik ditambahkan.');
    }

    public function edit(Polyclinic $polyclinic)
    {
        return view('admin.polyclinics.edit', compact('polyclinic'));
    }

    public function update(Request $request, Polyclinic $polyclinic)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $polyclinic->update($validated);

        return redirect()->route('admin.polyclinics.index')->with('success', 'Poliklinik diperbarui.');
    }

    public function destroy(Polyclinic $polyclinic)
    {
        $polyclinic->delete();

        return redirect()->route('admin.polyclinics.index')->with('success', 'Poliklinik dihapus.');
    }
}
