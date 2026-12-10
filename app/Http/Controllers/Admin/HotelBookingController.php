<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHotelBookingRequest;
use App\Models\HotelBooking;
use App\Models\TrashItem;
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
            ->with(['hotel', 'user'])
            ->when($status !== '', fn (Builder $query): Builder => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.hotel-bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
        ]);
    }

    public function show(HotelBooking $hotelBooking): View
    {
        $hotelBooking->load(['hotel.destination', 'user']);

        return view('admin.hotel-bookings.show', [
            'booking' => $hotelBooking,
        ]);
    }

    public function update(UpdateHotelBookingRequest $request, HotelBooking $hotelBooking): RedirectResponse
    {
        $hotelBooking->update($request->validated());

        return redirect()
            ->route('admin.hotel-bookings.show', $hotelBooking)
            ->with('success', 'Hotel booking & room allocation updated successfully.');
    }

    public function destroy(HotelBooking $hotelBooking): RedirectResponse
    {
        $hotelBooking->delete();

        return redirect()
            ->route('admin.hotel-bookings.index')
            ->with('success', 'Hotel booking deleted successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.hotel-bookings.index');
        }

        $action = $request->string('action')->trim()->toString();
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one hotel booking.');
        }

        $bookings = HotelBooking::query()->whereIn('id', $ids)->get();

        if (in_array($action, array_keys(HotelBooking::STATUSES), true)) {
            HotelBooking::query()->whereIn('id', $ids)->update(['status' => $action]);

            return back()->with('success', count($bookings).' hotel booking(s) marked as '.HotelBooking::STATUSES[$action].'.');
        }

        if ($action === 'trash') {
            $moved = 0;
            foreach ($bookings as $booking) {
                TrashItem::trash($booking, $request->user()?->id);
                $moved++;
            }

            return back()->with('success', $moved.' hotel booking(s) moved to Trash.');
        }

        if ($action === 'delete') {
            foreach ($bookings as $booking) {
                $booking->delete();
            }

            return back()->with('success', count($bookings).' hotel booking(s) deleted permanently.');
        }

        return back()->with('error', 'Unknown bulk action requested.');
    }
}
