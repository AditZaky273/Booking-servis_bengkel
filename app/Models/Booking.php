<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'service_id',
        'teknisi_id', 
        'booking_date',
        'booking_time',
        'vehicle_type',
        'vehicle_brand',
        'vehicle_plate',
        'notes',
        'status',
        'total_price',
        'payment_method',
        'payment_proof',
    ];
protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    // Relasi ke User (Customer)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    // Relasi ke Teknisi (User dengan role teknisi)
    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    // Alias untuk teknisi (untuk backward compatibility)
    public function technician()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    // Relasi ke Reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}