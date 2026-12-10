@extends('layouts.admin')

@section('title', 'Hotel Bookings')
@section('page_title', 'Hotel Reservations')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">All Hotel Bookings</h2>
            <div class="table-actions">
                <a href="{{ route('admin.hotel-bookings.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline' }}">All</a>
                @foreach (\App\Models\HotelBooking::STATUSES as $key => $label)
                    <a href="{{ route('admin.hotel-bookings.index', ['status' => $key]) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
                @endforeach
                @php $trashedHotelBookings = \App\Models\TrashItem::query()->where('item_type', 'hotel_booking')->count(); @endphp
                <a href="{{ route('admin.trash.index', ['type' => 'hotel_booking']) }}" class="btn btn-sm btn-outline">
                    Trash ({{ $trashedHotelBookings }})
                </a>
            </div>
        </div>

        <form action="{{ route('admin.hotel-bookings.bulk') }}" method="POST" id="hotelBookingsBulkForm">
            @csrf
            <div class="bulk-toolbar" id="hotelBookingsBulkBar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #E9F6F9; border: 1px solid #C4E7F0; padding: 10px 16px; border-radius: 10px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: var(--admin-sidebar); font-size: 13.5px;">
                    <span id="hotelBookingsSelectedCount">0</span> bookings selected
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="submit" name="action" value="confirmed" class="btn btn-outline btn-sm">Confirm</button>
                    <button type="submit" name="action" value="checked_in" class="btn btn-outline btn-sm">Check In</button>
                    <button type="submit" name="action" value="cancelled" class="btn btn-outline btn-sm">Cancel</button>
                    <button type="submit" name="action" value="trash" class="btn btn-outline btn-sm" style="color: #92400E; border-color: #FCD34D;">Move to Trash</button>
                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete selected hotel bookings?')">Delete</button>
                </div>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 38px; text-align: center;">
                            <input type="checkbox" id="selectAllHotelBookings" aria-label="Select all hotel bookings">
                        </th>
                        <th>Code &amp; Guest</th>
                        <th>Property &amp; Meal Plan</th>
                        <th>Stay Dates</th>
                        <th>Room Allocation</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="ids[]" value="{{ $booking->id }}" form="hotelBookingsBulkForm" class="hotel-booking-checkbox" aria-label="Select {{ $booking->booking_code }}">
                            </td>
                            <td>
                                <strong>{{ $booking->booking_code }}</strong>
                                <div>{{ $booking->customer_name }}</div>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->customer_phone }}</div>
                            </td>
                            <td>
                                <strong>{{ $booking->hotel?->name ?? 'Deleted Property' }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->rooms_count }} rm &bull; {{ $booking->guests_count }} guests &bull; {{ $booking->mealPlanLabel() }}</div>
                            </td>
                            <td>
                                {{ $booking->check_in_date->format('M d') }} &rarr; {{ $booking->check_out_date->format('M d, Y') }}
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->nights_count }} night(s)</div>
                            </td>
                            <td>{{ $booking->room_allocation ?: 'Unassigned' }}</td>
                            <td>₹{{ number_format((float) $booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'checked_in' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.hotel-bookings.show', $booking) }}" class="btn btn-outline btn-sm">Manage</a>
                                    <form action="{{ route('admin.hotel-bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Delete this hotel booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8">No hotel bookings found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $bookings->links() }}
        </div>
    </div>

    <script>
        (function () {
            var all = document.getElementById('selectAllHotelBookings');
            var boxes = Array.from(document.querySelectorAll('.hotel-booking-checkbox'));
            var bar = document.getElementById('hotelBookingsBulkBar');
            var count = document.getElementById('hotelBookingsSelectedCount');

            function sync() {
                var selected = boxes.filter(function (c) { return c.checked; }).length;
                if (count) count.textContent = selected;
                if (bar) bar.style.display = selected > 0 ? 'flex' : 'none';
            }

            all?.addEventListener('change', function () {
                boxes.forEach(function (b) { b.checked = all.checked; });
                sync();
            });
            boxes.forEach(function (b) { b.addEventListener('change', sync); });
        })();
    </script>
@endsection
