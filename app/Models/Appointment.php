<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 'provider_id', 'service_id', 'slot_id',
        'date', 'start_time', 'end_time', 'status', 'notes',
        'rejection_reason', 'approved_at',
    ];

    protected $casts = [
        'date'        => 'date',
        'approved_at' => 'datetime',
    ];

    // Status constants
    const STATUS_PENDING    = 'pending';
    const STATUS_APPROVED   = 'approved';
    const STATUS_REJECTED   = 'rejected';
    const STATUS_CANCELLED  = 'cancelled';
    const STATUS_RESCHEDULED = 'rescheduled';
    const STATUS_COMPLETED  = 'completed';

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function slot()
    {
        return $this->belongsTo(AvailabilitySlot::class, 'slot_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            'approved'   => 'badge-success',
            'rejected'   => 'badge-danger',
            'cancelled'  => 'badge-secondary',
            'rescheduled'=> 'badge-info',
            'completed'  => 'badge-primary',
            default      => 'badge-warning',
        };
    }

    public function statusIcon(): string
    {
        return match($this->status) {
            'approved'   => '✅',
            'rejected'   => '❌',
            'cancelled'  => '🚫',
            'rescheduled'=> '🔄',
            'completed'  => '🎉',
            default      => '⏳',
        };
    }
}
