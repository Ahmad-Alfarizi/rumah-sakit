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
        $galleries = Gallery::latest()->get();

        $heroPath = file_exists(public_path('storage/hero/rs.png'))
            ? 'hero/rs.png'
            : $galleries->first(function (Gallery $gallery) {
                return $gallery->image_path && file_exists(public_path('storage/'.$gallery->image_path));
            })?->image_path;

        return view('public.home', compact('profile', 'polyclinics', 'doctors', 'articles', 'galleries', 'heroPath'));
    }
}
