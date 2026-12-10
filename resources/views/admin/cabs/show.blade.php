@extends('layouts.admin')

@section('title', $cab->name)
@section('page_title', $cab->name)

@section('content')
    <div class="two-col-grid">
        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Cab Details</h2>
                <div class="table-actions">
                    <a href="{{ route('admin.cabs.edit', $cab) }}" class="btn btn-primary btn-sm">Edit</a>
                    <a href="{{ route('admin.cabs.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
                </div>
            </div>

            <img src="{{ $cab->imageUrl() }}" alt="{{ $cab->name }}" style="width: 100%; height: 220px; object-fit: cover; border-radius: 10px; margin-bottom: 16px;">

            <table class="admin-table">
                <tbody>
                    <tr><th>Category</th><td>{{ $cab->categoryLabel() }}</td></tr>
                    <tr><th>Base Location</th><td>{{ $cab->base_location }}</td></tr>
                    <tr><th>Transmission / Fuel</th><td>{{ ucfirst($cab->transmission) }} / {{ ucfirst($cab->fuel_type) }}</td></tr>
                    <tr><th>Capacity</th><td>{{ $cab->seats }} Seats &bull; {{ $cab->luggage_capacity }} Bags</td></tr>
                    <tr><th>Tariff</th><td>₹{{ number_format((float) $cab->price_per_day, 2) }} / day @if($cab->price_per_km)(₹{{ number_format((float) $cab->price_per_km, 2) }}/km)@endif</td></tr>
                    <tr><th>Total Bookings</th><td>{{ $cab->bookings_count }}</td></tr>
                    <tr><th>Status</th><td>{{ $cab->is_active ? 'Active' : 'Inactive' }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Recent Dispatch Bookings</h2>
                <a href="{{ route('admin.cab-bookings.index') }}" class="btn btn-outline btn-sm">All Cab Bookings</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Passenger</th>
                        <th>Pickup</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td><a href="{{ route('admin.cab-bookings.show', $booking) }}" style="font-weight: 700;">{{ $booking->booking_code }}</a></td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->pickup_date->format('M d, Y') }}</td>
                            <td><span class="badge badge-neutral">{{ $booking->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No bookings for this cab yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
