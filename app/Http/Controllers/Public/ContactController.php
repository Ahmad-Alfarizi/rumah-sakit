<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\HospitalProfile;

class ContactController extends Controller
{
    public function index()
    {
        $profile = HospitalProfile::first();

        return view('public.contact', compact('profile'));
    }
}
