<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_code', 'patient_id', 'polyclinic_id', 'doctor_id', 'visit_date',
        'requested_period', 'complaint', 'administrative_note', 'status',
        'handled_by', 'handled_at',
    ];

    protected $casts = [
        'visit_date' => 'date',
        'handled_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if (empty($appointment->reference_code)) {
                $appointment->reference_code = static::generateReferenceCode();
            }
            if (empty($appointment->status)) {
                $appointment->status = 'pending';
            }
        });
    }

    public static function generateReferenceCode(): string
    {
        do {
            $code = 'APT-'.strtoupper(bin2hex(random_bytes(4)));
        } while (static::where('reference_code', $code)->exists());

        return $code;
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function polyclinic()
    {
        return $this->belongsTo(Polyclinic::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
