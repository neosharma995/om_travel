@extends('layouts.admin')

@section('title', 'Cab Booking '.$booking->booking_code)
@section('page_title', 'Cab Booking '.$booking->booking_code)

@section('content')
    <div class="two-col-grid">
        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Reservation Details</h2>
                <a href="{{ route('admin.cab-bookings.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
            </div>
            <table class="admin-table">
                <tbody>
                    <tr><th>Booking Code</th><td><strong>{{ $booking->booking_code }}</strong></td></tr>
                    <tr><th>Vehicle</th><td>{{ $booking->cab?->name ?? 'Deleted Cab' }}</td></tr>
                    <tr><th>Trip Type</th><td>{{ $booking->tripTypeLabel() }}</td></tr>
                    <tr><th>Route</th><td>{{ $booking->pickup_location }} &rarr; {{ $booking->dropoff_location }}</td></tr>
                    <tr><th>Pickup Date / Time</th><td>{{ $booking->pickup_date->format('F d, Y') }} {{ $booking->pickup_time ? '('.$booking->pickup_time.')' : '' }}</td></tr>
                    <tr><th>Return Date</th><td>{{ $booking->return_date?->format('F d, Y') ?? 'Single day / One-way' }}</td></tr>
                    <tr><th>Duration / Pax</th><td>{{ $booking->days_count }} day(s) &bull; {{ $booking->passengers }} passenger(s)</td></tr>
                    <tr><th>Customer</th><td>{{ $booking->customer_name }} ({{ $booking->customer_email }} / {{ $booking->customer_phone }})</td></tr>
                    <tr><th>Estimated Total</th><td><strong>₹{{ number_format((float) $booking->total_price, 2) }}</strong></td></tr>
                    <tr><th>Special Requests</th><td>{{ $booking->special_requests ?: 'None' }}</td></tr>
                </tbody>
            </table>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Dispatch &amp; Driver Assignment</h2>
            </div>

            <form action="{{ route('admin.cab-bookings.update', $booking) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="status" class="form-label">Booking Status *</label>
                    <select id="status" name="status" class="form-control">
                        @foreach (\App\Models\CabBooking::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $booking->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="assigned_driver_name" class="form-label">Assigned Driver Name</label>
                    <input type="text" id="assigned_driver_name" name="assigned_driver_name" value="{{ old('assigned_driver_name', $booking->assigned_driver_name) }}" class="form-control" placeholder="e.g. Rakesh Thakur">
                </div>

                <div class="form-group">
                    <label for="assigned_driver_phone" class="form-label">Driver Contact Phone</label>
                    <input type="text" id="assigned_driver_phone" name="assigned_driver_phone" value="{{ old('assigned_driver_phone', $booking->assigned_driver_phone) }}" class="form-control" placeholder="+91 98160 11223">
                </div>

                <div class="form-group">
                    <label for="vehicle_number" class="form-label">Vehicle Registration Number</label>
                    <input type="text" id="vehicle_number" name="vehicle_number" value="{{ old('vehicle_number', $booking->vehicle_number) }}" class="form-control" placeholder="HP 01A 4820">
                </div>

                <div class="form-group">
                    <label for="admin_notes" class="form-label">Dispatch Notes</label>
                    <textarea id="admin_notes" name="admin_notes" class="form-control">{{ old('admin_notes', $booking->admin_notes) }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Dispatch Assignment</button>
                </div>
            </form>
        </div>
    </div>
@endsection
