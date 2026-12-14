<?php

namespace App\Models;

use App\Models\Concerns\HasSeoMetadata;
use App\Support\MediaUrl;
use Database\Factories\CabFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cab extends Model
{
    /** @use HasFactory<CabFactory> */
    use HasFactory;

    use HasSeoMetadata;

    public const CATEGORIES = [
        'sedan' => 'Sedan (Dzire / Etios)',
        'suv' => 'Mountain SUV (Innova / Ertiga)',
        '4x4' => 'High-Altitude 4x4 (Scorpio / Fortuner)',
        'tempo_traveller' => 'Tempo Traveller (12–17 Seater)',
        'luxury' => 'Luxury Executive',
    ];

    public const TRANSMISSIONS = [
        'manual' => 'Manual',
        'automatic' => 'Automatic',
    ];

    public const FUEL_TYPES = [
        'diesel' => 'Diesel',
        'petrol' => 'Petrol',
        'hybrid' => 'Hybrid',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'transmission',
        'fuel_type',
        'seats',
        'luggage_capacity',
        'has_ac',
        'driver_included',
        'price_per_day',
        'price_per_km',
        'base_location',
        'features',
        'description',
        'image',
        'is_featured',
        'is_active',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'robots',
    ];

    /**
     * @return HasMany<CabBooking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(CabBooking::class);
    }

    /**
     * @return BelongsToMany<Tour, $this>
     */
    public function tours(): BelongsToMany
    {
        return $this->belongsToMany(Tour::class)
            ->withPivot('sort_order')
            ->withTimestamps();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function imageUrl(): string
    {
        return MediaUrl::resolve($this->image, '/images/cabs/innova-crysta.jpg');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst(str_replace('_', ' ', $this->category));
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->latest('id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'seats' => 'integer',
            'luggage_capacity' => 'integer',
            'has_ac' => 'boolean',
            'driver_included' => 'boolean',
            'price_per_day' => 'decimal:2',
            'price_per_km' => 'decimal:2',
            'features' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
