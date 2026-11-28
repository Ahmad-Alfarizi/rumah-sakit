<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HospitalProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_name', 'tagline', 'history', 'vision', 'mission', 'objectives',
        'address', 'phone', 'email', 'emergency_phone', 'operating_hours', 'map_url',
    ];
}
