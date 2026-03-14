<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvailabilitySlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id', 'date', 'start_time', 'end_time', 'is_booked',
    ];

    protected $casts = [
        'is_booked' => 'boolean',
        'date'      => 'date',
    ];

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function appointment()
    {
        return $this->hasOne(Appointment::class, 'slot_id');
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_booked', false)->where('date', '>=', now()->toDateString());
    }
}
