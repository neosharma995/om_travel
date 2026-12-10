@extends('layouts.admin')

@section('title', 'Cab Fleet')
@section('page_title', 'Cab Fleet Management')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">All Fleet Vehicles</h2>
                <div style="font-size: 12.5px; color: var(--admin-muted); margin-top: 2px;">
                    Manage mountain SUVs, 4x4 expeditions, sedans, and tempo travellers
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                @php $trashedCabsCount = \App\Models\TrashItem::query()->where('item_type', 'cab')->count(); @endphp
                <a href="{{ route('admin.trash.index', ['type' => 'cab']) }}" class="btn btn-outline btn-sm">
                    Trashed Cabs ({{ $trashedCabsCount }})
                </a>
                <a href="{{ route('admin.cabs.create') }}" class="btn btn-primary">+ Add Cab Vehicle</a>
            </div>
        </div>

        <form action="{{ route('admin.cabs.bulk') }}" method="POST" id="cabsBulkForm">
            @csrf
            <div class="bulk-toolbar" id="cabsBulkBar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #E9F6F9; border: 1px solid #C4E7F0; padding: 10px 16px; border-radius: 10px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: var(--admin-sidebar); font-size: 13.5px;">
                    <span id="cabsSelectedCount">0</span> cabs selected
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="submit" name="action" value="activate" class="btn btn-outline btn-sm">Activate</button>
                    <button type="submit" name="action" value="deactivate" class="btn btn-outline btn-sm">Deactivate</button>
                    <button type="submit" name="action" value="feature" class="btn btn-outline btn-sm">Feature</button>
                    <button type="submit" name="action" value="trash" class="btn btn-outline btn-sm" style="color: #92400E; border-color: #FCD34D;">Move to Trash</button>
                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete selected cabs?')">Delete Permanently</button>
                </div>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 38px; text-align: center;">
                            <input type="checkbox" id="selectAllCabs" aria-label="Select all cabs">
                        </th>
                        <th>Photo</th>
                        <th>Vehicle</th>
                        <th>Hub Location</th>
                        <th>Capacity</th>
                        <th>Tariff / Day</th>
                        <th>Bookings</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($cabs as $cab)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="ids[]" value="{{ $cab->id }}" form="cabsBulkForm" class="cab-row-checkbox" aria-label="Select {{ $cab->name }}">
                            </td>
                            <td><img src="{{ $cab->imageUrl() }}" alt="{{ $cab->name }}" class="admin-thumb"></td>
                            <td>
                                <strong>{{ $cab->name }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">
                                    {{ $cab->categoryLabel() }} &bull; {{ ucfirst($cab->fuel_type) }}
                                </div>
                            </td>
                            <td>{{ $cab->base_location }}</td>
                            <td>{{ $cab->seats }} Seats / {{ $cab->luggage_capacity }} Bags</td>
                            <td>₹{{ number_format((float) $cab->price_per_day, 2) }}</td>
                            <td>{{ $cab->bookings_count }}</td>
                            <td>
                                <span class="badge {{ $cab->is_active ? 'badge-success' : 'badge-neutral' }}">
                                    {{ $cab->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.cabs.show', $cab) }}" class="btn btn-outline btn-sm">View</a>
                                    <a href="{{ route('admin.cabs.edit', $cab) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form action="{{ route('admin.cabs.destroy', $cab) }}" method="POST" onsubmit="return confirm('Delete this cab vehicle?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9">No cab vehicles added yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $cabs->links() }}
        </div>
    </div>

    <script>
        (function () {
            var all = document.getElementById('selectAllCabs');
            var boxes = Array.from(document.querySelectorAll('.cab-row-checkbox'));
            var bar = document.getElementById('cabsBulkBar');
            var count = document.getElementById('cabsSelectedCount');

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
