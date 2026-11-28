<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Article;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Polyclinic;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'patients' => Patient::count(),
            'appointments' => Appointment::count(),
            'pending' => Appointment::where('status', 'pending')->count(),
            'doctors' => Doctor::count(),
            'polyclinics' => Polyclinic::count(),
            'articles' => Article::count(),
        ];
        $recent = Appointment::with(['patient', 'polyclinic', 'doctor'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
