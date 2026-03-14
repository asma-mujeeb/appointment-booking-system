<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'specialization', 'bio', 'fee', 'address',
        'category', 'is_approved', 'experience_years', 'consultation_duration',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'fee' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function availabilitySlots()
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating(): float
    {
        return $this->reviews()->avg('rating') ?? 0.0;
    }

    public function reviewCount(): int
    {
        return $this->reviews()->count();
    }

    public function photoUrl(): string
    {
        return $this->user->photoUrl();
    }
}
