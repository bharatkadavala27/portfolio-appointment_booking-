<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineSuggestion extends Model
{
    protected $table = 'medicine_suggestions';
    protected $fillable = [
        'medicine_name',
        'dosage',
        'duration',
        'instruction',
    ];
}
