<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CabBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabBookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString();

        $bookings = CabBooking::query()
            ->with('cab')
            ->forCustomer($request->user())
            ->when($status !== '', fn (Builder $query): Builder => $query->where('status', $status))
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('customer.cab-bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
        ]);
    }

    public function cancel(Request $request, CabBooking $cabBooking): RedirectResponse
    {
        abort_unless($cabBooking->belongsToCustomer($request->user()), 403);

        if ($cabBooking->status !== 'pending') {
            return back()->with('error', 'Only pending cab bookings can be cancelled.');
        }

        $cabBooking->update(['status' => 'cancelled']);

        return back()->with('success', 'Cab booking '.$cabBooking->booking_code.' cancelled.');
    }
}
