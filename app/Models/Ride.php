<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_code',
        'customer_id',
        'driver_id',
        'pickup_location',
        'destination',
        'pickup_latitude',
        'pickup_longitude',
        'destination_latitude',
        'destination_longitude',
        'ride_date',
        'ride_time',
        'estimated_fare',
        'actual_fare',
        'distance_km',
        'estimated_minutes',
        'ride_status',
        'cancellation_reason',
        'accepted_at',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'ride_date' => 'date',
            'ride_time' => 'datetime:H:i',
            'estimated_fare' => 'decimal:2',
            'actual_fare' => 'decimal:2',
            'distance_km' => 'decimal:2',
            'accepted_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    public function rating(): HasOne
    {
        return $this->hasOne(RideRating::class);
    }

    public function scopePending($query)
    {
        return $query->where('ride_status', 'pending');
    }

    public function scopeAccepted($query)
    {
        return $query->where('ride_status', 'accepted');
    }

    public function scopeInProgress($query)
    {
        return $query->where('ride_status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('ride_status', 'completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('ride_status', 'cancelled');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('ride_date', [$startDate, $endDate]);
    }

    public function isPending(): bool
    {
        return $this->ride_status === 'pending';
    }

    public function isAccepted(): bool
    {
        return $this->ride_status === 'accepted';
    }

    public function isInProgress(): bool
    {
        return $this->ride_status === 'in_progress';
    }

    public function isCompleted(): bool
    {
        return $this->ride_status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->ride_status === 'cancelled';
    }

    public function statusLabel(): string
    {
        return match($this->ride_status) {
            'pending' => 'Pending',
            'accepted' => 'Accepted',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => 'Unknown',
        };
    }

    public function statusColor(): string
    {
        return match($this->ride_status) {
            'pending' => 'warning',
            'accepted' => 'info',
            'in_progress' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}
