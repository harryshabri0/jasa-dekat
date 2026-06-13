<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'provider_id',
        'service_id',
        'service_package_id',
        'booking_date',
        'reschedule_requested_date',
        'reschedule_requested_by',
        'reschedule_note',
        'reschedule_status',
        'address',
        'note',
        'problem_description',
        'item_type',
        'item_detail',
        'quantity',
        'status',
        'estimated_price',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'datetime',
            'reschedule_requested_date' => 'datetime',
            'estimated_price' => 'decimal:2',
            'quantity' => 'integer',
            'status' => BookingStatus::class,
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function servicePackage(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(BookingMessage::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(BookingComplaint::class);
    }

    public function rescheduleRequester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reschedule_requested_by');
    }

    public function canBeReviewedBy(User $user): bool
    {
        return $this->customer_id === $user->id
            && $this->status === BookingStatus::Completed
            && ! $this->review()->exists();
    }
}
