<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HospitalProfile;
use Illuminate\Http\Request;

class HospitalProfileController extends Controller
{
    public function edit()
    {
        $profile = HospitalProfile::firstOrNew([]);

        return view('admin.hospital-profile.edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'hospital_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'history' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'objectives' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email',
            'emergency_phone' => 'nullable|string|max:50',
            'operating_hours' => 'nullable|string|max:255',
            'map_url' => 'nullable|string',
        ]);

        $profile = HospitalProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            HospitalProfile::create($validated);
        }

        return redirect()->route('admin.hospital-profile.edit')->with('success', 'Profil diperbarui.');
    }
}
