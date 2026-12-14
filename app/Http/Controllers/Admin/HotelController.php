<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HotelRequest;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\TrashItem;
use App\Support\MediaUrl;
use App\Support\SeoPayload;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(): View
    {
        $hotels = Hotel::query()
            ->with('destination')
            ->withCount('bookings')
            ->ordered()
            ->paginate(10);

        return view('admin.hotels.index', [
            'hotels' => $hotels,
        ]);
    }

    public function create(): View
    {
        return view('admin.hotels.create', [
            'hotel' => new Hotel([
                'property_type' => 'resort',
                'star_rating' => 4,
                'price_per_night' => 4500,
                'max_guests_per_room' => 3,
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'rating' => 4.8,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 0,
            ]),
            'destinations' => Destination::query()->ordered()->get(),
        ]);
    }

    public function store(HotelRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = MediaUrl::storeUpload(
            $request->file('image_file'),
            'hotels',
            null,
            $validated['image'] ?? '/images/hotels/deodar-resort-manali.jpg',
        );

        Hotel::query()->create([
            'destination_id' => ($validated['destination_id'] ?? null) ?: null,
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique('hotels', $validated['slug'] ?? $validated['name']),
            'property_type' => $validated['property_type'],
            'star_rating' => (int) $validated['star_rating'],
            'location' => $validated['location'],
            'room_type' => $validated['room_type'],
            'price_per_night' => $validated['price_per_night'],
            'max_guests_per_room' => (int) $validated['max_guests_per_room'],
            'amenities' => $this->parseLines($validated['amenities_text'] ?? null),
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'],
            'check_in_time' => $validated['check_in_time'],
            'check_out_time' => $validated['check_out_time'],
            'image' => $imagePath,
            'rating' => $validated['rating'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            ...SeoPayload::extract($validated),
        ]);

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel property created successfully.');
    }

    public function show(Hotel $hotel): View
    {
        $hotel->load('destination')->loadCount('bookings');
        $recentBookings = $hotel->bookings()->latest()->limit(5)->get();

        return view('admin.hotels.show', [
            'hotel' => $hotel,
            'recentBookings' => $recentBookings,
        ]);
    }

    public function edit(Hotel $hotel): View
    {
        return view('admin.hotels.edit', [
            'hotel' => $hotel,
            'destinations' => Destination::query()->ordered()->get(),
        ]);
    }

    public function update(HotelRequest $request, Hotel $hotel): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = MediaUrl::storeUpload(
            $request->file('image_file'),
            'hotels',
            $hotel->image,
            $validated['image'] ?? null,
        );

        $hotel->update([
            'destination_id' => ($validated['destination_id'] ?? null) ?: null,
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique('hotels', $validated['slug'] ?? $validated['name'], $hotel->id),
            'property_type' => $validated['property_type'],
            'star_rating' => (int) $validated['star_rating'],
            'location' => $validated['location'],
            'room_type' => $validated['room_type'],
            'price_per_night' => $validated['price_per_night'],
            'max_guests_per_room' => (int) $validated['max_guests_per_room'],
            'amenities' => $this->parseLines($validated['amenities_text'] ?? null),
            'summary' => $validated['summary'] ?? null,
            'description' => $validated['description'],
            'check_in_time' => $validated['check_in_time'],
            'check_out_time' => $validated['check_out_time'],
            'image' => $imagePath,
            'rating' => $validated['rating'],
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            ...SeoPayload::extract($validated),
        ]);

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel property updated successfully.');
    }

    public function destroy(Hotel $hotel): RedirectResponse
    {
        MediaUrl::deleteIfStored($hotel->image);
        $hotel->delete();

        return redirect()
            ->route('admin.hotels.index')
            ->with('success', 'Hotel property deleted successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.hotels.index');
        }

        $action = $request->string('action')->trim()->toString();
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one hotel property.');
        }

        $hotels = Hotel::query()->whereIn('id', $ids)->get();

        if ($action === 'activate') {
            Hotel::query()->whereIn('id', $ids)->update(['is_active' => true]);

            return back()->with('success', count($hotels).' hotel(s) activated.');
        }

        if ($action === 'deactivate') {
            Hotel::query()->whereIn('id', $ids)->update(['is_active' => false]);

            return back()->with('success', count($hotels).' hotel(s) deactivated.');
        }

        if ($action === 'feature') {
            Hotel::query()->whereIn('id', $ids)->update(['is_featured' => true]);

            return back()->with('success', count($hotels).' hotel(s) marked as featured.');
        }

        if ($action === 'trash') {
            $moved = 0;
            foreach ($hotels as $hotel) {
                TrashItem::trash($hotel, $request->user()?->id);
                $moved++;
            }

            return back()->with('success', $moved.' hotel(s) moved to Trash.');
        }

        if ($action === 'delete') {
            foreach ($hotels as $hotel) {
                MediaUrl::deleteIfStored($hotel->image);
                $hotel->delete();
            }

            return back()->with('success', count($hotels).' hotel(s) deleted permanently.');
        }

        return back()->with('error', 'Unknown bulk action requested.');
    }

    /**
     * @return array<int, string>|null
     */
    private function parseLines(?string $text): ?array
    {
        if ($text === null || trim($text) === '') {
            return null;
        }

        $lines = preg_split('/[\r\n,]+/', $text) ?: [];
        $items = array_values(array_filter(array_map('trim', $lines), fn (string $value): bool => $value !== ''));

        return $items !== [] ? $items : null;
    }
}
