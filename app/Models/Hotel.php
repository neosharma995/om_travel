<?php

namespace App\Models;

use App\Models\Concerns\HasSeoMetadata;
use App\Support\MediaUrl;
use Database\Factories\HotelFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    /** @use HasFactory<HotelFactory> */
    use HasFactory;

    use HasSeoMetadata;

    public const PROPERTY_TYPES = [
        'resort' => 'Mountain Resort & Chalets',
        'boutique_hotel' => 'Boutique Hotel',
        'heritage_stay' => 'Heritage Property',
        'mountain_camp' => 'Luxury Glamping & Tents',
    ];

    protected $fillable = [
        'destination_id',
        'name',
        'slug',
        'property_type',
        'star_rating',
        'location',
        'room_type',
        'price_per_night',
        'max_guests_per_room',
        'amenities',
        'summary',
        'description',
        'check_in_time',
        'check_out_time',
        'image',
        'rating',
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
     * @return BelongsTo<Destination, $this>
     */
    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    /**
     * @return HasMany<HotelBooking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(HotelBooking::class);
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
        return MediaUrl::resolve($this->image, '/images/hotels/deodar-resort-manali.jpg');
    }

    public function propertyTypeLabel(): string
    {
        return self::PROPERTY_TYPES[$this->property_type] ?? ucfirst(str_replace('_', ' ', $this->property_type));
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
            'star_rating' => 'integer',
            'price_per_night' => 'decimal:2',
            'max_guests_per_room' => 'integer',
            'amenities' => 'array',
            'rating' => 'decimal:1',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
