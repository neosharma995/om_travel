<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CabBooking;
use App\Models\HotelBooking;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $baseBookings = Booking::query()->forCustomer($user);
        $baseCabBookings = CabBooking::query()->forCustomer($user);
        $baseHotelBookings = HotelBooking::query()->forCustomer($user);

        $stats = [
            'totalBookings' => (clone $baseBookings)->count(),
            'confirmedBookings' => (clone $baseBookings)->where('status', 'confirmed')->count(),
            'pendingBookings' => (clone $baseBookings)->where('status', 'pending')->count(),
            'totalSpent' => (float) (clone $baseBookings)->where('status', '!=', 'cancelled')->sum('total_price')
                + (float) (clone $baseCabBookings)->where('status', '!=', 'cancelled')->sum('total_price')
                + (float) (clone $baseHotelBookings)->where('status', '!=', 'cancelled')->sum('total_price'),
            'cabBookingsCount' => (clone $baseCabBookings)->count(),
            'hotelBookingsCount' => (clone $baseHotelBookings)->count(),
        ];

        $recentBookings = (clone $baseBookings)
            ->with('tour.destination')
            ->latest()
            ->limit(5)
            ->get();

        $recentCabBookings = (clone $baseCabBookings)
            ->with('cab')
            ->latest()
            ->limit(4)
            ->get();

        $recentHotelBookings = (clone $baseHotelBookings)
            ->with('hotel')
            ->latest()
            ->limit(4)
            ->get();

        $recentInquiries = Inquiry::query()
            ->whereRaw('LOWER(email) = ?', [Str::lower($user->email)])
            ->latest()
            ->limit(5)
            ->get();

        return view('customer.dashboard', [
            'user' => $user,
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'recentCabBookings' => $recentCabBookings,
            'recentHotelBookings' => $recentHotelBookings,
            'recentInquiries' => $recentInquiries,
        ]);
    }
}
