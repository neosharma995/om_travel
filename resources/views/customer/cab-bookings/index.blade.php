@extends('layouts.customer')

@section('title', 'My Cab Bookings')
@section('page_title', 'My Cab Reservations')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <h2 class="panel-title">Cab Reservations</h2>
            <div class="table-actions">
                <a href="{{ route('customer.cab-bookings.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline' }}">All</a>
                @foreach (\App\Models\CabBooking::STATUSES as $key => $label)
                    <a href="{{ route('customer.cab-bookings.index', ['status' => $key]) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
                @endforeach
                <a href="{{ route('cabs.index') }}" class="btn btn-sm btn-primary">+ Book Cab</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code &amp; Vehicle</th>
                        <th>Route &amp; Trip Type</th>
                        <th>Schedule</th>
                        <th>Driver Assignment</th>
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
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->cab?->name ?? 'Removed Cab' }}</div>
                            </td>
                            <td>
                                <strong>{{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->tripTypeLabel() }} &bull; {{ $booking->passengers }} pax</div>
                            </td>
                            <td>
                                {{ $booking->pickup_date->format('M d, Y') }}
                                @if ($booking->return_date)
                                    &rarr; {{ $booking->return_date->format('M d, Y') }}
                                @endif
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->days_count }} day(s) {{ $booking->pickup_time ? '• '.$booking->pickup_time : '' }}</div>
                            </td>
                            <td>
                                @if ($booking->assigned_driver_name)
                                    <strong>{{ $booking->assigned_driver_name }}</strong>
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->assigned_driver_phone }} &bull; {{ $booking->vehicle_number }}</div>
                                @else
                                    <span style="font-size: 12px; color: var(--admin-muted);">Pending dispatch</span>
                                @endif
                            </td>
                            <td>₹{{ number_format((float) $booking->total_price, 2) }}</td>
                            <td>
                                <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'completed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('customer.cab-bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this cab booking?')">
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
                            <td colspan="7">No cab bookings found. <a href="{{ route('cabs.index') }}" style="color: var(--admin-accent-dark); font-weight: 700;">Browse cabs</a></td>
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
