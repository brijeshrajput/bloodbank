<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address',
        'state',
        'image_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bloodSamples()
    {
        return $this->hasMany(BloodSample::class);
    }
}
