@extends('layouts.admin')

@section('title', 'Hotel Booking '.$booking->booking_code)
@section('page_title', 'Hotel Booking '.$booking->booking_code)

@section('content')
    <div class="two-col-grid">
        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Reservation Summary</h2>
                <a href="{{ route('admin.hotel-bookings.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
            </div>
            <table class="admin-table">
                <tbody>
                    <tr><th>Booking Code</th><td><strong>{{ $booking->booking_code }}</strong></td></tr>
                    <tr><th>Property</th><td>{{ $booking->hotel?->name ?? 'Deleted Hotel' }}</td></tr>
                    <tr><th>Destination</th><td>{{ $booking->hotel?->destination?->name ?? $booking->hotel?->location ?? '—' }}</td></tr>
                    <tr><th>Check-In / Out</th><td>{{ $booking->check_in_date->format('F d, Y') }} &rarr; {{ $booking->check_out_date->format('F d, Y') }} ({{ $booking->nights_count }} nights)</td></tr>
                    <tr><th>Rooms / Guests</th><td>{{ $booking->rooms_count }} Room(s) &bull; {{ $booking->guests_count }} Guest(s)</td></tr>
                    <tr><th>Meal Plan</th><td>{{ $booking->mealPlanLabel() }}</td></tr>
                    <tr><th>Primary Guest</th><td>{{ $booking->customer_name }} ({{ $booking->customer_email }} / {{ $booking->customer_phone }})</td></tr>
                    <tr><th>Total Price</th><td><strong>₹{{ number_format((float) $booking->total_price, 2) }}</strong></td></tr>
                    <tr><th>Special Requests</th><td>{{ $booking->special_requests ?: 'None' }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Confirmation &amp; Room Allocation</h2>
            </div>

            <form action="{{ route('admin.hotel-bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="status" class="form-label">Booking Status *</label>
                    <select id="status" name="status" class="form-control">
                        @foreach (\App\Models\HotelBooking::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $booking->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="room_allocation" class="form-label">Allocated Suite / Room Number</label>
                    <input type="text" id="room_allocation" name="room_allocation" value="{{ old('room_allocation', $booking->room_allocation) }}" class="form-control" placeholder="e.g. Suite 304 (Pine Ridge Wing)">
                </div>

                <div class="form-group">
                    <label for="admin_notes" class="form-label">Concierge Notes</label>
                    <textarea id="admin_notes" name="admin_notes" class="form-control">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Stay Assignment</button>
                </div>
            </form>
        </div>
    </div>
@endsection
