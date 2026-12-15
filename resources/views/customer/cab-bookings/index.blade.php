@extends('layouts.customer')

@section('title', 'My Cab Bookings')
@section('page_title', 'My Cab Reservations')

@section('content')
    @php
        $cabFilterPills = collect([
            ['label' => 'All', 'href' => route('customer.cab-bookings.index'), 'active' => $status === ''],
        ])->merge(
            collect(\App\Models\CabBooking::STATUSES)->map(fn ($label, $key) => [
                'label' => $label,
                'href' => route('customer.cab-bookings.index', ['status' => $key]),
                'active' => $status === $key,
            ])
        )->all();
    @endphp

    {{-- Native Mobile App View --}}
    <div class="m-only m-acc-page">
        <div class="m-acc-head">
            <h2 class="m-acc-heading">Cab Reservations</h2>
            <a href="{{ route('cabs.index') }}" class="m-acc-cta-pill">+ Book Cab</a>
        </div>

        <x-mobile.filter-pills :items="$cabFilterPills" />

        <div class="m-acc-list">
            @forelse ($bookings as $booking)
                <article class="m-acc-card">
                    <div class="m-acc-card-top m-acc-card-top--no-thumb">
                        <div class="m-acc-card-info">
                            <div class="m-acc-title-row">
                                <span class="m-acc-code">{{ $booking->booking_code }}</span>
                                <span class="badge {{ $booking->status === 'confirmed' || $booking->status === 'completed' ? 'badge-success' : ($booking->status === 'cancelled' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $booking->statusLabel() }}
                                </span>
                            </div>
                            <h3>{{ $booking->cab?->name ?? 'Removed Cab' }}</h3>
                            <p class="m-acc-sub">{{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }} &bull; {{ $booking->tripTypeLabel() }} &bull; {{ $booking->passengers }} pax</p>
                        </div>
                    </div>

                    <div class="m-acc-meta-grid">
                        <div class="m-acc-meta-cell">
                            <span>Schedule</span>
                            <strong>
                                {{ $booking->pickup_date->format('M d, Y') }}
                                @if ($booking->return_date)
                                    &ndash; {{ $booking->return_date->format('M d') }}
                                @endif
                            </strong>
                            <small>{{ $booking->days_count }} day(s){{ $booking->pickup_time ? ' • '.$booking->pickup_time : '' }}</small>
                        </div>
                        <div class="m-acc-meta-cell">
                            <span>Driver &amp; Vehicle</span>
                            @if ($booking->assigned_driver_name)
                                <strong>{{ $booking->assigned_driver_name }}</strong>
                                <small>{{ $booking->vehicle_number ?: $booking->assigned_driver_phone }}</small>
                            @else
                                <strong>Pending dispatch</strong>
                                <small>Details shared before pickup</small>
                            @endif
                        </div>
                    </div>

                    <div class="m-acc-card-foot">
                        <div class="m-acc-price">₹{{ number_format((float) $booking->total_price, 0) }}</div>
                        <div class="m-acc-actions">
                            @if ($booking->status === 'pending')
                                <form action="{{ route('customer.cab-bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Cancel this cab booking?')">
                                    @csrf
                                    <button type="submit" class="m-acc-btn m-acc-btn--danger">Cancel</button>
                                </form>
                            @elseif ($booking->cab)
                                <a href="{{ route('cabs.show', $booking->cab) }}" class="m-acc-btn m-acc-btn--outline">View Cab</a>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="m-acc-empty">
                    <h3>No cab bookings found</h3>
                    <p>Book a private chauffeur-driven cab for your next mountain trip.</p>
                    <a href="{{ route('cabs.index') }}" class="m-acc-cta-pill">Browse Cabs</a>
                </div>
            @endforelse
        </div>

        @if ($bookings->hasPages())
            <div class="m-acc-pagination">{{ $bookings->links() }}</div>
        @endif
    </div>

    <div class="panel-card m-hide-mobile">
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
