<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BloodSample extends Model
{
    use HasFactory;

    protected $fillable = [
        'hospital_id', 'blood_type', 'quantity'
    ];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }

    public function requests()
    {
        return $this->hasMany(Request::class);
    }
}
