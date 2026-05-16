<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'patient_id',
        'appointment_id',
        'notes',
        'attachments', // ✅ added attachments field
        'diagnosis',
        'prescribed_at',
    ];


    protected $casts = [
    'attachments' => 'array',
];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function medicines()
    {
        return $this->hasMany(PrescriptionMedicine::class);
    }
}
