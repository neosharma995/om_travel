@extends('layouts.customer')

@section('title', request()->query('view') === 'dashboard' ? 'Overview' : 'My Account')
@section('page_title', 'Traveller Dashboard')

@section('content')
    {{-- Native Mobile App Overview View --}}
    <div class="m-only m-acc-page">
        <div class="m-acc-welcome-card">
            <div class="m-acc-welcome-copy">
                <h2>Welcome back, {{ explode(' ', trim($user->name))[0] }}!</h2>
                <p>Track your upcoming trips, cab dispatches, hotel stays, and concierge requests.</p>
            </div>
            <a href="{{ route('tours.index') }}" class="m-acc-welcome-cta">
                <span>Explore Tours</span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                    <polyline points="9 18 15 12 9 6" />
                </svg>
            </a>
        </div>

        <div class="m-pl-kpi-grid m-acc-kpi-grid">
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['totalBookings'] }}</strong>
                <span>Tour Bookings</span>
            </div>
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['cabBookingsCount'] }}</strong>
                <span>Cab Bookings</span>
            </div>
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['hotelBookingsCount'] }}</strong>
                <span>Hotel Stays</span>
            </div>
            <div class="m-pl-kpi-card">
                <strong>₹{{ number_format($stats['totalSpent'], 0) }}</strong>
                <span>Total Spend</span>
            </div>
        </div>

        {{-- Recent Tour Bookings --}}
        <section class="m-acc-block">
            <div class="m-acc-head">
                <h3 class="m-acc-heading">Recent Tour Bookings</h3>
                <a href="{{ route('customer.bookings.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-acc-list">
                @forelse ($recentBookings as $booking)
                    <article class="m-acc-card">
                        <div class="m-acc-card-top m-acc-card-top--no-thumb">
                            <div class="m-acc-card-info">
                                <div class="m-acc-title-row">
                                    <h3>{{ $booking->tour?->title ?? 'Tour Package' }}</h3>
                                    <span class="badge {{ $booking->status === 'confirmed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                                <p class="m-acc-sub">{{ $booking->travel_date->format('M d, Y') }} &bull; {{ $booking->guests }} {{ \Illuminate\Support\Str::plural('guest', $booking->guests) }}</p>
                            </div>
                        </div>
                        <div class="m-acc-card-foot">
                            <div class="m-acc-price">₹{{ number_format((float) $booking->total_price, 0) }}</div>
                            <div class="m-acc-actions">
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this booking?')">
                                        @csrf
                                        <button type="submit" class="m-acc-btn m-acc-btn--danger">Cancel</button>
                                    </form>
                                @elseif ($booking->tour)
                                    <a href="{{ route('tours.show', $booking->tour) }}" class="m-acc-btn m-acc-btn--outline">View Tour</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="m-acc-empty m-acc-empty--compact">
                        <p>No tour bookings yet. <a href="{{ route('tours.index') }}">Browse tours</a></p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Recent Cab Reservations --}}
        <section class="m-acc-block">
            <div class="m-acc-head">
                <h3 class="m-acc-heading">Cab Reservations</h3>
                <a href="{{ route('customer.cab-bookings.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-acc-list">
                @forelse ($recentCabBookings as $booking)
                    <article class="m-acc-card">
                        <div class="m-acc-card-top m-acc-card-top--no-thumb">
                            <div class="m-acc-card-info">
                                <div class="m-acc-title-row">
                                    <span class="m-acc-code">{{ $booking->booking_code }}</span>
                                    <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'completed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $booking->statusLabel() }}
                                    </span>
                                </div>
                                <h3>{{ $booking->cab?->name ?? 'Cab' }}</h3>
                                <p class="m-acc-sub">
                                    {{ $booking->pickup_date->format('M d, Y') }} &bull;
                                    {{ $booking->assigned_driver_name ? $booking->assigned_driver_name.' ('.$booking->vehicle_number.')' : 'Awaiting dispatch' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="m-acc-empty m-acc-empty--compact">
                        <p>No cab bookings yet. <a href="{{ route('cabs.index') }}">Book a cab</a></p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Recent Hotel Stays --}}
        <section class="m-acc-block">
            <div class="m-acc-head">
                <h3 class="m-acc-heading">Hotel Stays</h3>
                <a href="{{ route('customer.hotel-bookings.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-acc-list">
                @forelse ($recentHotelBookings as $booking)
                    <article class="m-acc-card">
                        <div class="m-acc-card-top m-acc-card-top--no-thumb">
                            <div class="m-acc-card-info">
                                <div class="m-acc-title-row">
                                    <span class="m-acc-code">{{ $booking->booking_code }}</span>
                                    <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'checked_in' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $booking->statusLabel() }}
                                    </span>
                                </div>
                                <h3>{{ $booking->hotel?->name ?? 'Hotel Stay' }}</h3>
                                <p class="m-acc-sub">Check-in {{ $booking->check_in_date->format('M d, Y') }} &bull; {{ $booking->room_allocation ?: 'Awaiting room' }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="m-acc-empty m-acc-empty--compact">
                        <p>No hotel stays yet. <a href="{{ route('hotels.index') }}">Explore stays</a></p>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Recent Inquiries --}}
        <section class="m-acc-block">
            <div class="m-acc-head">
                <h3 class="m-acc-heading">Recent Inquiries</h3>
                <a href="{{ route('customer.inquiries.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-acc-list">
                @forelse ($recentInquiries as $inquiry)
                    <article class="m-acc-card">
                        <div class="m-acc-card-top m-acc-card-top--no-thumb">
                            <div class="m-acc-card-info">
                                <div class="m-acc-title-row">
                                    <h3>{{ $inquiry->subject }}</h3>
                                    <span class="badge {{ $inquiry->status === 'replied' ? 'badge-success' : ($inquiry->status === 'new' ? 'badge-warning' : 'badge-neutral') }}">
                                        {{ ucfirst($inquiry->status) }}
                                    </span>
                                </div>
                                <p class="m-acc-sub">Sent {{ $inquiry->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="m-acc-empty m-acc-empty--compact">
                        <p>No inquiries sent yet. <a href="{{ route('contact.create') }}">Send a message</a></p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <div class="customer-hero-banner m-hide-mobile">
        <div>
            <h2>Welcome back, {{ $user->name }}!</h2>
            <p>Track your upcoming adventures, manage reservations, and reach out to your travel concierge anytime.</p>
        </div>
        <a href="{{ route('tours.index') }}" class="btn btn-primary">Explore Tours &rarr;</a>
    </div>

    <div class="kpi-grid m-hide-mobile">
        <div class="kpi-card">
            <div class="kpi-label">Tour Bookings</div>
            <div class="kpi-value">{{ $stats['totalBookings'] }}</div>
            <div class="kpi-sub">{{ $stats['confirmedBookings'] }} confirmed / {{ $stats['pendingBookings'] }} pending</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Cab Bookings</div>
            <div class="kpi-value">{{ $stats['cabBookingsCount'] }}</div>
            <div class="kpi-sub">Chauffeur transfers &amp; circuits</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Hotel Stays</div>
            <div class="kpi-value">{{ $stats['hotelBookingsCount'] }}</div>
            <div class="kpi-sub">Resorts &amp; retreats reserved</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Total Travel Spend</div>
            <div class="kpi-value">₹{{ number_format($stats['totalSpent'], 0) }}</div>
            <div class="kpi-sub">Tours, cabs &amp; hotels combined</div>
        </div>
    </div>

    <div class="two-col-grid m-hide-mobile">
        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">My Recent Bookings</h2>
                <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Tour</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->tour?->title ?? 'Tour Package' }}</strong>
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->guests }} {{ \Illuminate\Support\Str::plural('guest', $booking->guests) }}</div>
                                </td>
                                <td>{{ $booking->travel_date->format('M d, Y') }}</td>
                                <td>₹{{ number_format((float) $booking->total_price, 2) }}</td>
                                <td>
                                    <span class="badge {{ $booking->status === 'confirmed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td>
                                    @if ($booking->status === 'pending')
                                        <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this booking?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                        </form>
                                    @else
                                        <span style="font-size: 12px; color: var(--admin-muted);">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">You have no bookings yet. <a href="{{ route('tours.index') }}" style="color: var(--admin-accent-dark); font-weight: 700;">Browse tours</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Recent Inquiries</h2>
                <a href="{{ route('customer.inquiries.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Sent</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentInquiries as $inquiry)
                            <tr>
                                <td><strong>{{ $inquiry->subject }}</strong></td>
                                <td>{{ $inquiry->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge {{ $inquiry->status === 'replied' ? 'badge-success' : ($inquiry->status === 'new' ? 'badge-warning' : 'badge-neutral') }}">
                                        {{ $inquiry->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">No inquiries sent yet. <a href="{{ route('contact.create') }}" style="color: var(--admin-accent-dark); font-weight: 700;">Send a message</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="two-col-grid m-hide-mobile" style="margin-top: 24px;">
        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">My Cab Reservations</h2>
                <a href="{{ route('customer.cab-bookings.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Code &amp; Cab</th>
                            <th>Pickup Date</th>
                            <th>Driver / Vehicle</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentCabBookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->booking_code }}</strong>
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->cab?->name ?? 'Cab' }}</div>
                                </td>
                                <td>{{ $booking->pickup_date->format('M d, Y') }}</td>
                                <td>
                                    @if ($booking->assigned_driver_name)
                                        <strong>{{ $booking->assigned_driver_name }}</strong>
                                        <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->vehicle_number }}</div>
                                    @else
                                        <span style="font-size: 12px; color: var(--admin-muted);">Awaiting dispatch</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'completed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $booking->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No cab bookings yet. <a href="{{ route('cabs.index') }}" style="color: var(--admin-accent-dark); font-weight: 700;">Book a cab</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">My Hotel Stays</h2>
                <a href="{{ route('customer.hotel-bookings.index') }}" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Code &amp; Hotel</th>
                            <th>Check-In</th>
                            <th>Room Assigned</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentHotelBookings as $booking)
                            <tr>
                                <td>
                                    <strong>{{ $booking->booking_code }}</strong>
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->hotel?->name ?? 'Hotel Stay' }}</div>
                                </td>
                                <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                                <td>{{ $booking->room_allocation ?: 'Awaiting allocation' }}</td>
                                <td>
                                    <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'checked_in' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $booking->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No hotel stays yet. <a href="{{ route('hotels.index') }}" style="color: var(--admin-accent-dark); font-weight: 700;">Explore stays</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
