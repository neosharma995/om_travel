@extends('layouts.customer')

@section('title', 'My Hotel Bookings')
@section('page_title', 'My Hotel Reservations')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">Hotel Reservations</h2>
            <div class="table-actions">
                <a href="{{ route('customer.hotel-bookings.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline' }}">All</a>
                @foreach (\App\Models\HotelBooking::STATUSES as $key => $label)
                    <a href="{{ route('customer.hotel-bookings.index', ['status' => $key]) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('hotels.index') }}" class="btn btn-sm btn-primary">+ Book Hotel</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code &amp; Property</th>
                        <th>Dates</th>
                        <th>Rooms &amp; Plan</th>
                        <th>Allocated Room</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                <strong>{{ $booking->booking_code }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->hotel?->name ?? 'Removed Property' }}</div>
                            </td>
                            <td>
                                {{ $booking->check_in_date->format('M d, Y') }} &rarr; {{ $booking->check_out_date->format('M d, Y') }}
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->nights_count }} night(s)</div>
                            </td>
                            <td>
                                {{ $booking->rooms_count }} Room(s) &bull; {{ $booking->guests_count }} Guest(s)
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->mealPlanLabel() }}</div>
                            </td>
                            <td>
                                {{ $booking->room_allocation ?: 'Pending check-in assignment' }}
                            </td>
                            <td>₹{{ number_format((float) $booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'checked_in' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('customer.hotel-bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this hotel reservation?')">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                    </form>
                                @else
                                    <span style="font-size: 12px; color: var(--admin-muted);">{{ $booking->admin_notes ? 'Note attached' : '—' }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No hotel stays booked yet. <a href="{{ route('hotels.index') }}" style="color: var(--admin-accent-dark); font-weight: 700;">Browse hotels</a></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection
