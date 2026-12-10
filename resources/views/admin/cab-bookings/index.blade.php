@extends('layouts.admin')

@section('title', 'Cab Bookings')
@section('page_title', 'Cab Bookings & Dispatch')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">All Cab Reservations</h2>
            <div class="table-actions">
                <a href="{{ route('admin.cab-bookings.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline' }}">All</a>
                @foreach (\App\Models\CabBooking::STATUSES as $key => $label)
                    <a href="{{ route('admin.cab-bookings.index', ['status' => $key]) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
                @endforeach
                @php $trashedCabBookings = \App\Models\TrashItem::query()->where('item_type', 'cab_booking')->count(); @endphp
                <a href="{{ route('admin.trash.index', ['type' => 'cab_booking']) }}" class="btn btn-sm btn-outline">
                    Trash ({{ $trashedCabBookings }})
                </a>
            </div>
        </div>

        <form action="{{ route('admin.cab-bookings.bulk') }}" method="POST" id="cabBookingsBulkForm">
            @csrf
            <div class="bulk-toolbar" id="cabBookingsBulkBar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #E9F6F9; border: 1px solid #C4E7F0; padding: 10px 16px; border-radius: 10px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: var(--admin-sidebar); font-size: 13.5px;">
                    <span id="cabBookingsSelectedCount">0</span> bookings selected
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="submit" name="action" value="confirmed" class="btn btn-outline btn-sm">Confirm</button>
                    <button type="submit" name="action" value="completed" class="btn btn-outline btn-sm">Mark Completed</button>
                    <button type="submit" name="action" value="cancelled" class="btn btn-outline btn-sm">Cancel</button>
                    <button type="submit" name="action" value="trash" class="btn btn-outline btn-sm" style="color: #92400E; border-color: #FCD34D;">Move to Trash</button>
                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete selected cab bookings?')">Delete</button>
                </div>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 38px; text-align: center;">
                            <input type="checkbox" id="selectAllCabBookings" aria-label="Select all cab bookings">
                        </th>
                        <th>Code &amp; Customer</th>
                        <th>Vehicle &amp; Route</th>
                        <th>Schedule</th>
                        <th>Assigned Driver</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="ids[]" value="{{ $booking->id }}" form="cabBookingsBulkForm" class="cab-booking-checkbox" aria-label="Select {{ $booking->booking_code }}">
                            </td>
                            <td>
                                <strong>{{ $booking->booking_code }}</strong>
                                <div>{{ $booking->customer_name }}</div>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->customer_phone }}</div>
                            </td>
                            <td>
                                <strong>{{ $booking->cab?->name ?? 'Deleted Cab' }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}</div>
                            </td>
                            <td>
                                {{ $booking->pickup_date->format('M d, Y') }} ({{ $booking->days_count }}d)
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->tripTypeLabel() }}</div>
                            </td>
                            <td>
                                @if ($booking->assigned_driver_name)
                                    <strong>{{ $booking->assigned_driver_name }}</strong>
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->vehicle_number }}</div>
                                @else
                                    <span style="font-size: 12px; color: var(--admin-muted);">Unassigned</span>
                                @endif
                            </td>
                            <td>₹{{ number_format((float) $booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'completed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.cab-bookings.show', $booking) }}" class="btn btn-outline btn-sm">Manage</a>
                                    <form action="{{ route('admin.cab-bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Delete this cab booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8">No cab bookings found.</td></tr>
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
            var all = document.getElementById('selectAllCabBookings');
            var boxes = Array.from(document.querySelectorAll('.cab-booking-checkbox'));
            var bar = document.getElementById('cabBookingsBulkBar');
            var count = document.getElementById('cabBookingsSelectedCount');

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
