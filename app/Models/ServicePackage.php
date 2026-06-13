<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'name',
        'description',
        'price',
        'price_type',
        'is_inspection',
        'keywords',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_inspection' => 'boolean',
            'keywords' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function formattedPrice(): string
    {
        if (! $this->price) {
            return 'Harga konsultasi';
        }

        $price = 'Rp '.number_format((float) $this->price, 0, ',', '.');

        return match ($this->price_type) {
            'fixed' => $price,
            'per_hour' => $price.'/jam',
            'per_day' => $price.'/hari',
            'negotiable' => 'Mulai '.$price.' nego',
            default => 'Mulai '.$price,
        };
    }
}
