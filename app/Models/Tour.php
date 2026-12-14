<?php

namespace App\Models;

use App\Models\Concerns\HasSeoMetadata;
use App\Support\MediaUrl;
use Database\Factories\TourFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Tour extends Model
{
    /** @use HasFactory<TourFactory> */
    use HasFactory;

    use HasSeoMetadata;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'destination_id',
        'tour_category_id',
        'tour_type_id',
        'activity_id',
        'title',
        'slug',
        'location',
        'price',
        'duration_days',
        'duration_label',
        'rating',
        'reviews_count',
        'summary',
        'description',
        'highlights',
        'image',
        'is_featured',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'robots',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_days' => 'integer',
            'rating' => 'decimal:1',
            'reviews_count' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TourCategory::class, 'tour_category_id');
    }

    public function tourType(): BelongsTo
    {
        return $this->belongsTo(TourType::class, 'tour_type_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class, 'activity_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * @return BelongsToMany<Cab, $this>
     */
    public function cabs(): BelongsToMany
    {
        return $this->belongsToMany(Cab::class)
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('cab_tour.sort_order');
    }

    /**
     * @return BelongsToMany<Hotel, $this>
     */
    public function hotels(): BelongsToMany
    {
        return $this->belongsToMany(Hotel::class)
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderBy('hotel_tour.sort_order');
    }

    /**
     * Return active cabs specifically configured for this tour package, falling back to destination-hub matches.
     *
     * @return Collection<int, Cab>
     */
    public function availableCabs(): Collection
    {
        if ($this->cabs()->exists()) {
            return $this->cabs()->active()->ordered()->get();
        }

        $destinationName = trim((string) ($this->destination?->name ?? ''));
        if ($destinationName !== '') {
            $firstWord = explode(' ', str_replace([',', '&', '/'], ' ', $destinationName))[0] ?? '';
            if (strlen($firstWord) >= 3) {
                return Cab::query()
                    ->active()
                    ->where('base_location', 'like', '%'.$firstWord.'%')
                    ->ordered()
                    ->get();
            }
        }

        return collect();
    }

    /**
     * Return active hotels specifically configured for this tour package, falling back to destination properties.
     *
     * @return Collection<int, Hotel>
     */
    public function availableHotels(): Collection
    {
        if ($this->hotels()->exists()) {
            return $this->hotels()->active()->ordered()->get();
        }

        if ($this->destination_id !== null) {
            return Hotel::query()
                ->active()
                ->where('destination_id', $this->destination_id)
                ->ordered()
                ->get();
        }

        return collect();
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected function featured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return MediaUrl::resolve($this->image, '/images/seed/tour-greece.jpg');
    }

    /**
     * @return list<string>
     */
    public function highlightsList(): array
    {
        if ($this->highlights === null || trim($this->highlights) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $this->highlights) ?: [];

        return array_values(array_filter(array_map('trim', $lines), fn (string $line): bool => $line !== ''));
    }

    public function displayDuration(): string
    {
        if ($this->duration_label !== null && trim($this->duration_label) !== '') {
            return $this->duration_label;
        }

        return $this->duration_days.' Days';
    }
}
