@extends('layouts.customer')

@section('title', 'My Bookings')
@section('page_title', 'My Tour Bookings')

@section('content')
    @php
        $bookingFilterPills = [
            ['label' => 'All', 'href' => route('customer.bookings.index'), 'active' => $currentStatus === ''],
            ['label' => 'Pending', 'href' => route('customer.bookings.index', ['status' => 'pending']), 'active' => $currentStatus === 'pending'],
            ['label' => 'Confirmed', 'href' => route('customer.bookings.index', ['status' => 'confirmed']), 'active' => $currentStatus === 'confirmed'],
            ['label' => 'Cancelled', 'href' => route('customer.bookings.index', ['status' => 'cancelled']), 'active' => $currentStatus === 'cancelled'],
        ];
    @endphp

    {{-- Native Mobile App View --}}
    <div class="m-only m-acc-page">
        <div class="m-acc-head">
            <h2 class="m-acc-heading">Reservation History</h2>
            <a href="{{ route('tours.index') }}" class="m-acc-cta-pill">+ Book Tour</a>
        </div>

        <x-mobile.filter-pills :items="$bookingFilterPills" />

        <div class="m-acc-list">
            @forelse ($bookings as $booking)
                <article class="m-acc-card">
                    <div class="m-acc-card-top">
                        @if ($booking->tour)
                            <img src="{{ $booking->tour->imageUrl() }}" alt="{{ $booking->tour->title }}" class="m-acc-thumb" loading="lazy">
                        @endif
                        <div class="m-acc-card-info">
                            <div class="m-acc-title-row">
                                <h3>{{ $booking->tour?->title ?? 'Tour Package' }}</h3>
                                <span class="badge {{ $booking->status === 'confirmed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>
                            @if ($booking->tour?->destination)
                                <p class="m-acc-sub">{{ $booking->tour->destination->name }}</p>
                            @endif
                            @if ($booking->cab || $booking->hotel)
                                <p class="m-acc-addon">
                                    @if ($booking->cab) + {{ $booking->cabVehiclesCount() }}&times; {{ $booking->cab->name }} @endif
                                    @if ($booking->cab && $booking->hotel) &bull; @endif
                                    @if ($booking->hotel) + {{ $booking->hotelRoomsCount() }} rm &bull; {{ $booking->hotel->name }} @endif
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="m-acc-meta-grid">
                        <div class="m-acc-meta-cell">
                            <span>Travel Date</span>
                            <strong>{{ $booking->travel_date->format('M d, Y') }}</strong>
                        </div>
                        <div class="m-acc-meta-cell">
                            <span>Guests</span>
                            <strong>{{ $booking->guests }} {{ \Illuminate\Support\Str::plural('Guest', $booking->guests) }}</strong>
                        </div>
                    </div>

                    <div class="m-acc-card-foot">
                        <div class="m-acc-price">₹{{ number_format((float) $booking->total_price, 0) }}</div>
                        <div class="m-acc-actions">
                            @if ($booking->status === 'pending')
                                <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel booking #{{ $booking->id }}?')">
                                    @csrf
                                    <button type="submit" class="m-acc-btn m-acc-btn--danger">Cancel</button>
                                </form>
                            @endif
                            @if ($booking->tour)
                                <a href="{{ route('tours.show', $booking->tour) }}" class="m-acc-btn m-acc-btn--outline">View Tour</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-acc-empty">
                    <h3>No tour bookings found</h3>
                    <p>You don't have any reservations matching this filter yet.</p>
                    <a href="{{ route('tours.index') }}" class="m-acc-cta-pill">Explore Tours</a>
                </div>
            @endforelse
        </div>

        @if ($bookings->hasPages())
            <div class="m-acc-pagination">{{ $bookings->links() }}</div>
        @endif
    </div>

    <div class="panel-card m-hide-mobile">
        <div class="panel-header">
            <h2 class="panel-title">Reservation History</h2>
            <div class="filter-tabs">
                <a href="{{ route('customer.bookings.index') }}" class="filter-tab {{ $currentStatus === '' ? 'is-active' : '' }}">All</a>
                <a href="{{ route('customer.bookings.index', ['status' => 'pending']) }}" class="filter-tab {{ $currentStatus === 'pending' ? 'is-active' : '' }}">Pending</a>
                <a href="{{ route('customer.bookings.index', ['status' => 'confirmed']) }}" class="filter-tab {{ $currentStatus === 'confirmed' ? 'is-active' : '' }}">Confirmed</a>
                <a href="{{ route('customer.bookings.index', ['status' => 'cancelled']) }}" class="filter-tab {{ $currentStatus === 'cancelled' ? 'is-active' : '' }}">Cancelled</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Tour Package</th>
                        <th>Travel Date</th>
                        <th>Guests</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td>
                                @if ($booking->tour)
                                    <img src="{{ $booking->tour->imageUrl() }}" alt="{{ $booking->tour->title }}" class="admin-thumb">
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                <strong>{{ $booking->tour?->title ?? 'Tour Package' }}</strong>
                                @if ($booking->tour?->destination)
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $booking->tour->destination->name }}</div>
                                @endif
                                @if ($booking->cab || $booking->hotel)
                                    <div style="font-size: 11.5px; color: var(--admin-accent-dark); margin-top: 2px;">
                                        @if ($booking->cab) + {{ $booking->cabVehiclesCount() }}&times; {{ $booking->cab->name }} @endif
                                        @if ($booking->cab && $booking->hotel) &bull; @endif
                                        @if ($booking->hotel) + {{ $booking->hotelRoomsCount() }} rm &bull; {{ $booking->hotel->name }} @endif
                                    </div>
                                @endif
                            </td>
                            <td>{{ $booking->travel_date->format('M d, Y') }}</td>
                            <td>{{ $booking->guests }}</td>
                            <td><strong>₹{{ number_format((float) $booking->total_price, 2) }}</strong></td>
                            <td>
                                <span class="badge {{ $booking->status === 'confirmed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    @if ($booking->tour)
                                        <a href="{{ route('tours.show', $booking->tour) }}" class="btn btn-outline btn-sm">View Tour</a>
                                    @endif
                                    @if ($booking->status === 'pending')
                                        <form action="{{ route('customer.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel booking #{{ $booking->id }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No bookings found for this filter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $bookings->links() }}
    </div>
@endsection
