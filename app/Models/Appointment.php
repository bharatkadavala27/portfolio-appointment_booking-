<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';

    protected $fillable = [
        'patient_id',
        'date',
        'status',
        'time',
        'note',
        'doctor_id',
        'token_number', // Assuming doctor_id is the foreign key for the doctor
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }
}
