<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(StoreBookingRequest $request, Tour $tour): RedirectResponse
    {
        abort_unless($tour->is_active, 404);

        $validated = $request->validated();
        $guests = (int) $validated['guests'];

        $selectedCab = null;
        $cabAddonPrice = 0.0;
        if (! empty($validated['cab_id'])) {
            $selectedCab = $tour->availableCabs()->firstWhere('id', (int) $validated['cab_id']);
            if ($selectedCab === null) {
                throw ValidationException::withMessages([
                    'cab_id' => 'The selected cab is not compatible with this tour package.',
                ]);
            }
            $cabAddonPrice = Booking::calculateCabAddonPrice($selectedCab, $tour, $guests);
        }

        $selectedHotel = null;
        $hotelAddonPrice = 0.0;
        if (! empty($validated['hotel_id'])) {
            $selectedHotel = $tour->availableHotels()->firstWhere('id', (int) $validated['hotel_id']);
            if ($selectedHotel === null) {
                throw ValidationException::withMessages([
                    'hotel_id' => 'The selected hotel stay is not compatible with this tour package.',
                ]);
            }
            $hotelAddonPrice = Booking::calculateHotelAddonPrice($selectedHotel, $tour, $guests);
        }

        $totalPrice = round(((float) $tour->price * $guests) + $cabAddonPrice + $hotelAddonPrice, 2);

        $booking = Booking::query()->create([
            'tour_id' => $tour->id,
            'cab_id' => $selectedCab?->id,
            'hotel_id' => $selectedHotel?->id,
            'user_id' => $request->user()?->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'travel_date' => $validated['travel_date'],
            'guests' => $guests,
            'total_price' => $totalPrice,
            'cab_addon_price' => $cabAddonPrice,
            'hotel_addon_price' => $hotelAddonPrice,
            'special_requests' => $validated['special_requests'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('tours.show', $tour)
            ->with('booking_success', "Booking #{$booking->id} received! Our travel team will confirm your reservation shortly.");
    }
}
