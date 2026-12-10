<?php

namespace App\Models;

use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'tour_id',
        'cab_id',
        'hotel_id',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'travel_date',
        'guests',
        'total_price',
        'cab_addon_price',
        'hotel_addon_price',
        'special_requests',
        'status',
        'admin_notes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'guests' => 'integer',
            'total_price' => 'decimal:2',
            'cab_addon_price' => 'decimal:2',
            'hotel_addon_price' => 'decimal:2',
        ];
    }

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function cab(): BelongsTo
    {
        return $this->belongsTo(Cab::class);
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    public static function calculateCabVehiclesNeeded(Cab $cab, int $guests): int
    {
        return max(1, (int) ceil(max(1, $guests) / max(1, (int) $cab->seats)));
    }

    public static function calculateCabAddonPrice(Cab $cab, Tour $tour, int $guests = 1): float
    {
        $vehicles = self::calculateCabVehiclesNeeded($cab, $guests);

        return round((float) $cab->price_per_day * max(1, (int) $tour->duration_days) * $vehicles, 2);
    }

    public static function calculateHotelAddonPrice(Hotel $hotel, Tour $tour, int $guests): float
    {
        $nights = max(1, (int) $tour->duration_days - 1);
        $rooms = max(1, (int) ceil(max(1, $guests) / max(1, (int) $hotel->max_guests_per_room)));

        return round((float) $hotel->price_per_night * $nights * $rooms, 2);
    }

    public function cabVehiclesCount(): int
    {
        if (! $this->cab) {
            return 0;
        }

        return self::calculateCabVehiclesNeeded($this->cab, $this->guests);
    }

    public function hotelRoomsCount(): int
    {
        if (! $this->hotel) {
            return 0;
        }

        return max(1, (int) ceil(max(1, $this->guests) / max(1, (int) $this->hotel->max_guests_per_room)));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    #[Scope]
    protected function forCustomer(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $sub) use ($user): void {
            $sub->where('user_id', $user->id)
                ->orWhereRaw('LOWER(customer_email) = ?', [Str::lower($user->email)]);
        });
    }

    public function belongsToCustomer(User $user): bool
    {
        return $this->user_id === $user->id || strcasecmp($this->customer_email, $user->email) === 0;
    }
}
