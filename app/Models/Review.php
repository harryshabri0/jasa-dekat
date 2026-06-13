<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'customer_id',
        'provider_id',
        'rating',
        'punctuality_rating',
        'quality_rating',
        'communication_rating',
        'value_rating',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'punctuality_rating' => 'integer',
            'quality_rating' => 'integer',
            'communication_rating' => 'integer',
            'value_rating' => 'integer',
        ];
    }

    /**
     * @return array<string, int|null>
     */
    public function aspectRatings(): array
    {
        return [
            'Tepat waktu' => $this->punctuality_rating,
            'Kualitas' => $this->quality_rating,
            'Komunikasi' => $this->communication_rating,
            'Harga' => $this->value_rating,
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_id');
    }
}
