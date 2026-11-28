<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Polyclinic;

class PolyclinicController extends Controller
{
    public function index()
    {
        $polyclinics = Polyclinic::with('doctors')->orderBy('name')->paginate(12);

        return view('public.polyclinics.index', compact('polyclinics'));
    }

    public function show(Polyclinic $polyclinic)
    {
        $polyclinic->load(['doctors.specialization', 'schedules.doctor']);

        return view('public.polyclinics.show', compact('polyclinic'));
    }
}
