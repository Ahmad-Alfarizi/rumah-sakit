<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use App\Models\Polyclinic;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = DoctorSchedule::with(['doctor', 'polyclinic']);

        if ($request->filled('doctor')) {
            $query->whereHas('doctor', fn ($q) => $q->where('name', 'like', '%'.$request->doctor.'%'));
        }
        if ($request->filled('polyclinic')) {
            $query->where('polyclinic_id', $request->polyclinic);
        }

        $schedules = $query->orderBy('day_of_week')->orderBy('start_time')->paginate(20);
        $polyclinics = Polyclinic::orderBy('name')->get();

        return view('public.schedules.index', compact('schedules', 'polyclinics'));
    }
}
