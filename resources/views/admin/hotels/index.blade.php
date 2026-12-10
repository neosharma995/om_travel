@extends('layouts.admin')

@section('title', 'Hotels & Stays')
@section('page_title', 'Hotels & Stays')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">All Properties</h2>
                <div style="font-size: 12.5px; color: var(--admin-muted); margin-top: 2px;">
                    Manage resorts, heritage properties, boutique stays, and Spiti camps
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                @php $trashedHotelsCount = \App\Models\TrashItem::query()->where('item_type', 'hotel')->count(); @endphp
                <a href="{{ route('admin.trash.index', ['type' => 'hotel']) }}" class="btn btn-outline btn-sm">
                    Trashed Hotels ({{ $trashedHotelsCount }})
                </a>
                <a href="{{ route('admin.hotels.create') }}" class="btn btn-primary">+ Add Hotel Property</a>
            </div>
        </div>

        <form action="{{ route('admin.hotels.bulk') }}" method="POST" id="hotelsBulkForm">
            @csrf
            <div class="bulk-toolbar" id="hotelsBulkBar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #E9F6F9; border: 1px solid #C4E7F0; padding: 10px 16px; border-radius: 10px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: var(--admin-sidebar); font-size: 13.5px;">
                    <span id="hotelsSelectedCount">0</span> hotels selected
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="submit" name="action" value="activate" class="btn btn-outline btn-sm">Activate</button>
                    <button type="submit" name="action" value="deactivate" class="btn btn-outline btn-sm">Deactivate</button>
                    <button type="submit" name="action" value="feature" class="btn btn-outline btn-sm">Feature</button>
                    <button type="submit" name="action" value="trash" class="btn btn-outline btn-sm" style="color: #92400E; border-color: #FCD34D;">Move to Trash</button>
                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete selected hotels?')">Delete Permanently</button>
                </div>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 38px; text-align: center;">
                            <input type="checkbox" id="selectAllHotels" aria-label="Select all hotels">
                        </th>
                        <th>Photo</th>
                        <th>Property</th>
                        <th>Destination</th>
                        <th>Rate / Night</th>
                        <th>Rating</th>
                        <th>Bookings</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hotels as $hotel)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="ids[]" value="{{ $hotel->id }}" form="hotelsBulkForm" class="hotel-row-checkbox" aria-label="Select {{ $hotel->name }}">
                            </td>
                            <td><img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}" class="admin-thumb"></td>
                            <td>
                                <strong>{{ $hotel->name }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">
                                    {{ $hotel->star_rating }}&#9733; {{ $hotel->propertyTypeLabel() }} &bull; {{ $hotel->room_type }}
                                </div>
                            </td>
                            <td>{{ $hotel->destination?->name ?? $hotel->location }}</td>
                            <td>₹{{ number_format((float) $hotel->price_per_night, 2) }}</td>
                            <td>{{ number_format((float) $hotel->rating, 1) }}</td>
                            <td>{{ $hotel->bookings_count }}</td>
                            <td>
                                <span class="badge {{ $hotel->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $hotel->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.hotels.show', $hotel) }}" class="btn btn-outline btn-sm">View</a>
                                    <a href="{{ route('admin.hotels.edit', $hotel) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" onsubmit="return confirm('Delete this hotel property?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9">No hotels added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $hotels->links() }}
        </div>
    </div>

    <script>
        (function () {
            var all = document.getElementById('selectAllHotels');
            var boxes = Array.from(document.querySelectorAll('.hotel-row-checkbox'));
            var bar = document.getElementById('hotelsBulkBar');
            var count = document.getElementById('hotelsSelectedCount');

            function sync() {
                var selected = boxes.filter(function (c) { return c.checked; }).length;
                if (count) count.textContent = selected;
                if (bar) bar.style.display = selected > 0 ? 'flex' : 'none';
            }

            all?.addEventListener('change', function () {
                boxes.forEach(function (b) { b.checked = all.checked; });
                sync();
            });
            boxes.forEach(function (b) { b.addEventListener('change', sync); });
        })();
    </script>
@endsection
