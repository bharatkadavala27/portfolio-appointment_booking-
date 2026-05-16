<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $table = 'patients'; // Specify the table name if it's not the plural form of the model name
    protected $fillable = [
        'name',
        'phone',
        // 'date_of_birth',
        // 'joining_date',
        'age',
        'age_type', // Add age_type to fillable attributes
        'address', // ✅ added
      ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
