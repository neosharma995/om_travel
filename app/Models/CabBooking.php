<?php

namespace App\Models;

use Database\Factories\CabBookingFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class CabBooking extends Model
{
    /** @use HasFactory<CabBookingFactory> */
    use HasFactory;

    public const STATUSES = [
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    public const TRIP_TYPES = [
        'one_way' => 'One-Way Transfer',
        'round_trip' => 'Round Trip Circuit',
        'local_sightseeing' => 'Local Full-Day Sightseeing',
        'airport_transfer' => 'Airport / Railway Transfer',
    ];

    protected $fillable = [
        'cab_id',
        'user_id',
        'booking_code',
        'customer_name',
        'customer_email',
        'customer_phone',
        'trip_type',
        'pickup_location',
        'dropoff_location',
        'pickup_date',
        'return_date',
        'pickup_time',
        'passengers',
        'days_count',
        'total_price',
        'special_requests',
        'status',
        'assigned_driver_name',
        'assigned_driver_phone',
        'vehicle_number',
        'admin_notes',
    ];

    /**
     * @return BelongsTo<Cab, $this>
     */
    public function cab(): BelongsTo
    {
        return $this->belongsTo(Cab::class);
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

    public function tripTypeLabel(): string
    {
        return self::TRIP_TYPES[$this->trip_type] ?? ucfirst(str_replace('_', ' ', $this->trip_type));
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public static function generateBookingCode(): string
    {
        do {
            $code = 'CAB-'.now()->format('ym').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        } while (static::query()->where('booking_code', $code)->exists());

        return $code;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'pickup_date' => 'date',
            'return_date' => 'date',
            'passengers' => 'integer',
            'days_count' => 'integer',
            'total_price' => 'decimal:2',
        ];
    }
}
