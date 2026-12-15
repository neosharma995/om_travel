<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCabBookingRequest;
use App\Models\Cab;
use App\Models\CabBooking;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;

class CabBookingController extends Controller
{
    public function store(StoreCabBookingRequest $request, Cab $cab): RedirectResponse
    {
        abort_unless($cab->is_active, 404);

        $validated = $request->validated();
        $pickupDate = Carbon::parse($validated['pickup_date']);
        $isSingleTransfer = in_array($validated['trip_type'], ['one_way', 'airport_transfer'], true);

        $returnDate = $isSingleTransfer ? null : ($validated['return_date'] ?? null);
        $daysCount = $returnDate !== null
            ? max(1, (int) $pickupDate->diffInDays(Carbon::parse($returnDate)) + 1)
            : 1;

        $totalPrice = round($daysCount * (float) $cab->price_per_day, 2);

        $booking = CabBooking::query()->create([
            'cab_id' => $cab->id,
            'user_id' => $request->user()?->id,
            'booking_code' => CabBooking::generateBookingCode(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'],
            'trip_type' => $validated['trip_type'],
            'pickup_location' => $validated['pickup_location'],
            'dropoff_location' => $validated['dropoff_location'],
            'pickup_date' => $validated['pickup_date'],
            'return_date' => $returnDate,
            'pickup_time' => $validated['pickup_time'] ?? null,
            'passengers' => (int) $validated['passengers'],
            'days_count' => $daysCount,
            'total_price' => $totalPrice,
            'special_requests' => $validated['special_requests'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with(
            'booking_success',
            'Thank you! Your cab booking request ('.$booking->booking_code.') for '.$cab->name.' ('.$daysCount.' day(s), Est. ₹'.number_format($totalPrice).') is received. Our dispatch team will assign your driver shortly.'
        );
    }
}
