<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HospitalProfile;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = HospitalProfile::first();

        return view('public.profile', compact('profile'));
    }
}
