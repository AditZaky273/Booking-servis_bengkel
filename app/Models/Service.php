<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration_minutes',
        'image',
        'is_active',
    ];

    // Accessor untuk view yang pakai 'duration'
    public function getDurationAttribute()
    {
        return $this->duration_minutes;
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}