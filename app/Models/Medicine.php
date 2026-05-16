<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $table = 'medicines';

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'type',
        'price',
        'dosage',
        'days',
        'instruction',
    ];

    public function category()
    {
        return $this->belongsTo(MedicineCategory::class);
    }
}
