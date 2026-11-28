<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\News;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_published', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $doctors = Doctor::where('is_published', true)
            ->latest()
            ->limit(6)
            ->get();

        $news = News::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('home', compact('services', 'doctors', 'news'));
    }

    public function services(): View
    {
        $services = Service::where('is_published', true)
            ->orderBy('sort_order')
            ->get();

        return view('services.index', compact('services'));
    }

    public function doctors(): View
    {
        $doctors = Doctor::where('is_published', true)
            ->latest()
            ->get();

        return view('doctors.index', compact('doctors'));
    }

    public function news(): View
    {
        $news = News::published()
            ->latest('published_at')
            ->get();

        return view('news.index', compact('news'));
    }
}
