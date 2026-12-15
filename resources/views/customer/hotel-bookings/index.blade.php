@extends('layouts.customer')

@section('title', 'My Hotel Bookings')
@section('page_title', 'My Hotel Reservations')

@section('content')
    @php
        $hotelFilterPills = collect([
            ['label' => 'All', 'href' => route('customer.hotel-bookings.index'), 'active' => $status === ''],
        ])->merge(
            collect(\App\Models\HotelBooking::STATUSES)->map(fn ($label, $key) => [
                'label' => $label,
                'href' => route('customer.hotel-bookings.index', ['status' => $key]),
                'active' => $status === $key,
            ])
        )->all();
    @endphp

    {{-- Native Mobile App View --}}
    <div class="m-only m-acc-page">
        <div class="m-acc-head">
            <h2 class="m-acc-heading">Hotel Reservations</h2>
            <a href="{{ route('hotels.index') }}" class="m-acc-cta-pill">+ Book Hotel</a>
        </div>

        <x-mobile.filter-pills :items="$hotelFilterPills" />

        <div class="m-acc-list">
            @forelse ($bookings as $booking)
                <article class="m-acc-card">
                    <div class="m-acc-card-top m-acc-card-top--no-thumb">
                        <div class="m-acc-card-info">
                            <div class="m-acc-title-row">
                                <span class="m-acc-code">{{ $booking->booking_code }}</span>
                                <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'checked_in' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </div>
                            <h3>{{ $booking->hotel?->name ?? 'Removed Property' }}</h3>
                            <p class="m-acc-sub">{{ $booking->rooms_count }} Room(s) &bull; {{ $booking->guests_count }} Guest(s) &bull; {{ $booking->mealPlanLabel() }}</p>
                        </div>
                    </div>

                    <div class="m-acc-meta-grid">
                        <div class="m-acc-meta-cell">
                            <span>Stay Dates</span>
                            <strong>{{ $booking->check_in_date->format('M d') }} &ndash; {{ $booking->check_out_date->format('M d, Y') }}</strong>
                            <small>{{ $booking->nights_count }} night(s)</small>
                        </div>
                        <div class="m-acc-meta-cell">
                            <span>Room Assigned</span>
                            <strong>{{ $booking->room_allocation ?: 'Pending check-in' }}</strong>
                            <small>{{ $booking->mealPlanLabel() }}</small>
                        </div>
                    </div>

                    <div class="m-acc-card-foot">
                        <div class="m-acc-price">₹{{ number_format((float) $booking->total_price, 0) }}</div>
                        <div class="m-acc-actions">
                            @if ($booking->status === 'pending')
                                <form action="{{ route('customer.hotel-bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this hotel reservation?')">
                                    @csrf
                                    <button type="submit" class="m-acc-btn m-acc-btn--danger">Cancel</button>
                                </form>
                            @elseif ($booking->hotel)
                                <a href="{{ route('hotels.show', $booking->hotel) }}" class="m-acc-btn m-acc-btn--outline">View Stay</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-acc-empty">
                    <h3>No hotel stays booked yet</h3>
                    <p>Explore verified mountain resorts and boutique stays across Himachal.</p>
                    <a href="{{ route('hotels.index') }}" class="m-acc-cta-pill">Browse Hotels</a>
                </div>
            @endforelse
        </div>

        @if ($bookings->hasPages())
            <div class="m-acc-pagination">{{ $bookings->links() }}</div>
        @endif
    </div>

    <div class="panel-card m-hide-mobile">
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
