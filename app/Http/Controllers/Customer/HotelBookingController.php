<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\HotelBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelBookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();

        $bookings = HotelBooking::query()
            ->with('hotel')
            ->forCustomer($request->user())
            ->when($status !== '', fn (Builder $query): Builder => $query->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('customer.hotel-bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
        ]);
    }

    public function cancel(Request $request, HotelBooking $hotelBooking): RedirectResponse
    {
        abort_unless($hotelBooking->belongsToCustomer($request->user()), 403);

        if ($hotelBooking->status !== 'pending') {
            return back()->with('error', 'Only pending hotel bookings can be cancelled.');
        }

        $hotelBooking->update(['status' => 'cancelled']);

        return back()->with('success', 'Hotel booking '.$hotelBooking->booking_code.' cancelled.');
    }
}
