<?php

namespace App\Models;

use Database\Factories\HotelBookingFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class HotelBooking extends Model
{
    /** @use HasFactory<HotelBookingFactory> */
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'checked_in' => 'Checked In',
        'cancelled' => 'Cancelled',
    ];

    public const MEAL_PLANS = [
        'room_only' => 'Room Only (EP)',
        'breakfast_included' => 'Breakfast Included (CP)',
        'half_board' => 'Breakfast + Dinner (MAP)',
    ];

    public const MEAL_SUPPLEMENTS = [
        'room_only' => 0.0,
        'breakfast_included' => 600.0,
        'half_board' => 1400.0,
    ];

    public static function calculateTotalPrice(float $pricePerNight, int $nights, int $rooms, string $mealPlan): float
    {
        $supplement = self::MEAL_SUPPLEMENTS[$mealPlan] ?? 0.0;

        return round(($pricePerNight + $supplement) * max(1, $nights) * max(1, $rooms), 2);
    }

    protected $fillable = [
        'hotel_id',
        'user_id',
        'booking_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'check_in_date',
        'check_out_date',
        'nights_count',
        'rooms_count',
        'guests_count',
        'meal_plan',
        'total_price',
        'special_requests',
        'status',
        'room_allocation',
        'admin_notes',
    ];

    /**
     * @return BelongsTo<Hotel, $this>
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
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
        if ($user->isAdmin()) {
            return true;
        }

        return (int) $this->user_id === (int) $user->id || strcasecmp($this->customer_email, $user->email) === 0;
    }

    public function mealPlanLabel(): string
    {
        return self::MEAL_PLANS[$this->meal_plan] ?? ucfirst(str_replace('_', ' ', $this->meal_plan));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public static function generateBookingCode(): string
    {
        do {
            $code = 'HTL-'.now()->format('ym').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::query()->where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'nights_count' => 'integer',
            'rooms_count' => 'integer',
            'guests_count' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }
}
