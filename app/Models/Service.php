<?php

namespace App\Models;

use App\Enums\ServiceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price_start',
        'price_max',
        'price_type',
        'price_note',
        'warranty_days',
        'supports_emergency',
        'emergency_response_minutes',
        'location_area',
        'status',
        'view_count',
    ];

    protected function casts(): array
    {
        return [
            'price_start' => 'decimal:2',
            'price_max' => 'decimal:2',
            'warranty_days' => 'integer',
            'supports_emergency' => 'boolean',
            'emergency_response_minutes' => 'integer',
            'view_count' => 'integer',
            'status' => ServiceStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ServiceImage::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class)->orderBy('sort_order')->orderBy('name');
    }

    public function activePackages(): HasMany
    {
        return $this->packages()->where('is_active', true);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ServiceStatus::Active->value);
    }

    public function formattedPrice(): string
    {
        if (! $this->price_start) {
            return 'Harga konsultasi';
        }

        $price = 'Rp '.number_format((float) $this->price_start, 0, ',', '.');

        return match ($this->price_type) {
            'fixed' => $price,
            'per_hour' => $price.'/jam',
            'per_day' => $price.'/hari',
            'negotiable' => 'Mulai '.$price.' nego',
            default => 'Mulai '.$price,
        };
    }

    public function priceRangeLabel(): string
    {
        if (! $this->price_start && ! $this->price_max) {
            return 'Harga konsultasi';
        }

        $min = $this->price_start ? 'Rp '.number_format((float) $this->price_start, 0, ',', '.') : null;
        $max = $this->price_max ? 'Rp '.number_format((float) $this->price_max, 0, ',', '.') : null;

        if ($min && $max && $min !== $max) {
            return $min.' - '.$max;
        }

        if ($min) {
            return $this->price_type === 'fixed' ? $min : 'Mulai '.$min;
        }

        return 'Sampai '.$max;
    }

    public function warrantyLabel(): ?string
    {
        if (! $this->warranty_days) {
            return null;
        }

        return 'Garansi '.$this->warranty_days.' hari';
    }

    public function emergencyLabel(): ?string
    {
        if (! $this->supports_emergency) {
            return null;
        }

        if ($this->emergency_response_minutes) {
            return 'Darurat, respons estimasi '.$this->emergency_response_minutes.' menit';
        }

        return 'Menerima paket darurat';
    }

    public function hasJasaDekatGuarantee(): bool
    {
        return (bool) $this->provider?->is_verified && ! $this->provider?->is_blocked;
    }
}
