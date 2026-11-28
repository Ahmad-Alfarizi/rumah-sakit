<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Doctor;
use App\Models\Gallery;
use App\Models\HospitalProfile;
use App\Models\Polyclinic;

class HomeController extends Controller
{
    public function index()
    {
        $profile = HospitalProfile::first();
        $polyclinics = Polyclinic::orderBy('name')->take(6)->get();
        $doctors = Doctor::where('is_published', true)->with(['specialization', 'polyclinic'])->take(4)->get();
        $articles = Article::published()->latest('published_at')->take(3)->get();
        $galleries = Gallery::latest()->take(6)->get();

        return view('public.home', compact('profile', 'polyclinics', 'doctors', 'articles', 'galleries'));
    }
}
