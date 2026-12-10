<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateCabBookingRequest;
use App\Models\CabBooking;
use App\Models\TrashItem;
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
            ->with(['cab', 'user'])
            ->when($status !== '', fn (Builder $query): Builder => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.cab-bookings.index', [
            'bookings' => $bookings,
            'status' => $status,
        ]);
    }

    public function show(CabBooking $cabBooking): View
    {
        $cabBooking->load(['cab', 'user']);

        return view('admin.cab-bookings.show', [
            'booking' => $cabBooking,
        ]);
    }

    public function update(UpdateCabBookingRequest $request, CabBooking $cabBooking): RedirectResponse
    {
        $cabBooking->update($request->validated());

        return redirect()
            ->route('admin.cab-bookings.show', $cabBooking)
            ->with('success', 'Cab booking & dispatch assignment updated successfully.');
    }

    public function destroy(CabBooking $cabBooking): RedirectResponse
    {
        $cabBooking->delete();

        return redirect()
            ->route('admin.cab-bookings.index')
            ->with('success', 'Cab booking deleted successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.cab-bookings.index');
        }

        $action = $request->string('action')->trim()->toString();
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one cab booking.');
        }

        $bookings = CabBooking::query()->whereIn('id', $ids)->get();

        if (in_array($action, array_keys(CabBooking::STATUSES), true)) {
            CabBooking::query()->whereIn('id', $ids)->update(['status' => $action]);

            return back()->with('success', count($bookings).' cab booking(s) marked as '.CabBooking::STATUSES[$action].'.');
        }

        if ($action === 'trash') {
            $moved = 0;
            foreach ($bookings as $booking) {
                TrashItem::trash($booking, $request->user()?->id);
                $moved++;
            }

            return back()->with('success', $moved.' cab booking(s) moved to Trash.');
        }

        if ($action === 'delete') {
            foreach ($bookings as $booking) {
                $booking->delete();
            }

            return back()->with('success', count($bookings).' cab booking(s) deleted permanently.');
        }

        return back()->with('error', 'Unknown bulk action requested.');
    }
}
