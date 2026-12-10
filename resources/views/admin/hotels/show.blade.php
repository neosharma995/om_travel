@extends('layouts.admin')

@section('title', $hotel->name)
@section('page_title', $hotel->name)

@section('content')
    <div class="two-col-grid">
        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Property Overview</h2>
                <div class="table-actions">
                    <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-primary btn-sm">Edit</a>
                    <a href="{{ route('admin.hotels.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
                </div>
            </div>

            <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}" style="width: 100%; height: 220px; object-fit: cover; border-radius: 10px; margin-bottom: 16px;">

            <table class="admin-table">
                <tbody>
                    <tr><th>Type &amp; Class</th><td>{{ $hotel->star_rating }}&#9733; {{ $hotel->propertyTypeLabel() }}</td></tr>
                    <tr><th>Destination</th><td>{{ $hotel->destination?->name ?? 'General Himachal' }}</td></tr>
                    <tr><th>Address</th><td>{{ $hotel->location }}</td></tr>
                    <tr><th>Room Category</th><td>{{ $hotel->room_type }} (Max {{ $hotel->max_guests_per_room }} guests)</td></tr>
                    <tr><th>Nightly Rate</th><td>₹{{ number_format((float) $hotel->price_per_night, 2) }}</td></tr>
                    <tr><th>Check-In / Out</th><td>{{ $hotel->check_in_time }} / {{ $hotel->check_out_time }}</td></tr>
                    <tr><th>Total Bookings</th><td>{{ $hotel->bookings_count }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Recent Stay Reservations</h2>
                <a href="{{ route('admin.hotel-bookings.index') }}" class="btn btn-outline btn-sm">All Hotel Bookings</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Guest</th>
                        <th>Check-In</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td><a href="{{ route('admin.hotel-bookings.show', $booking) }}" style="font-weight: 700;">{{ $booking->booking_code }}</a></td>
                            <td>{{ $booking->customer_name }}</td>
                            <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                            <td><span class="badge badge-neutral">{{ $booking->statusLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">No stays reserved for this property yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
