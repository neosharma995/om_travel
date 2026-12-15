<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHotelBookingRequest;
use App\Models\Hotel;
use App\Models\HotelBooking;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;

class HotelBookingController extends Controller
{
    public function store(StoreHotelBookingRequest $request, Hotel $hotel): RedirectResponse
    {
        abort_unless($hotel->is_active, 404);

        $validated = $request->validated();
        $nightsCount = max(1, (int) Carbon::parse($validated['check_in_date'])->diffInDays(Carbon::parse($validated['check_out_date'])));
        $roomsCount = (int) $validated['rooms_count'];
        $totalPrice = HotelBooking::calculateTotalPrice(
            (float) $hotel->price_per_night,
            $nightsCount,
            $roomsCount,
            $validated['meal_plan'],
        );

        $booking = HotelBooking::query()->create([
            'hotel_id' => $hotel->id,
            'user_id' => $request->user()?->id,
            'booking_code' => HotelBooking::generateBookingCode(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'],
            'check_in_date' => $validated['check_in_date'],
            'check_out_date' => $validated['check_out_date'],
            'nights_count' => $nightsCount,
            'rooms_count' => $roomsCount,
            'guests_count' => (int) $validated['guests_count'],
            'meal_plan' => $validated['meal_plan'],
            'total_price' => $totalPrice,
            'special_requests' => $validated['special_requests'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with(
            'booking_success',
            'Thank you! Your hotel reservation request ('.$booking->booking_code.') at '.$hotel->name.' for '.$nightsCount.' night(s) / '.$roomsCount.' room(s) (Est. ₹'.number_format($totalPrice).') is submitted. Our concierge will confirm your room shortly.'
        );
    }
}
