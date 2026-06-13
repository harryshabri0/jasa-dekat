<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\ComplaintStatus;
use App\Support\ProviderAvailability;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class ProviderProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'business_name',
        'description',
        'portfolio_note',
        'city',
        'service_areas',
        'address',
        'phone',
        'operating_hours',
        'availability_schedule',
        'photo',
        'is_verified',
        'is_blocked',
    ];

    protected function casts(): array
    {
        return [
            'service_areas' => 'array',
            'availability_schedule' => 'array',
            'is_verified' => 'boolean',
            'is_blocked' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'provider_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'provider_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'provider_id');
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(BookingComplaint::class, 'provider_id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? Storage::url($this->photo) : null;
    }

    public function averageRating(): float
    {
        return round((float) $this->reviews()->avg('rating'), 1);
    }

    public function isAvailableAt(CarbonInterface $date): bool
    {
        return ProviderAvailability::isAvailableAt($this->availability_schedule, $date);
    }

    /**
     * @return array<int, string>
     */
    public function availabilityDisplay(): array
    {
        return ProviderAvailability::display($this->availability_schedule);
    }

    public function trustScore(): int
    {
        $score = 0;

        if ($this->is_verified) {
            $score += 20;
        }

        if (! $this->is_blocked) {
            $score += 10;
        }

        $score += min(30, (int) round($this->averageRating() * 6));
        $score += min(20, $this->bookings()->where('status', BookingStatus::Completed->value)->count() * 2);

        $openComplaints = $this->complaints()
            ->whereIn('status', [ComplaintStatus::Open->value, ComplaintStatus::InReview->value])
            ->count();
        $score += $openComplaints === 0 ? 10 : max(0, 10 - ($openComplaints * 3));

        $profileFields = collect([
            $this->business_name,
            $this->description,
            $this->city,
            $this->phone,
            $this->portfolio_note,
            $this->availability_schedule,
        ])->filter(fn (mixed $value): bool => filled($value))->count();

        $score += min(10, $profileFields * 2);

        return min(100, max(0, $score));
    }

    public function trustLabel(): string
    {
        $score = $this->trustScore();

        return match (true) {
            $score >= 85 => 'Sangat tepercaya',
            $score >= 70 => 'Tepercaya',
            $score >= 55 => 'Cukup tepercaya',
            default => 'Baru berkembang',
        };
    }
}
