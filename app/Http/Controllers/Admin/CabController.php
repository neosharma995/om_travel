<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CabRequest;
use App\Models\Cab;
use App\Models\TrashItem;
use App\Support\MediaUrl;
use App\Support\SeoPayload;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabController extends Controller
{
    public function index(): View
    {
        $cabs = Cab::query()
            ->withCount('bookings')
            ->ordered()
            ->paginate(10);

        return view('admin.cabs.index', [
            'cabs' => $cabs,
        ]);
    }

    public function create(): View
    {
        return view('admin.cabs.create', [
            'cab' => new Cab([
                'category' => 'suv',
                'transmission' => 'manual',
                'fuel_type' => 'diesel',
                'seats' => 6,
                'luggage_capacity' => 4,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 3800,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(CabRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = MediaUrl::storeUpload(
            $request->file('image_file'),
            'cabs',
            null,
            $validated['image'] ?? '/images/cabs/innova-crysta.jpg',
        );

        Cab::query()->create([
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique('cabs', $validated['slug'] ?? $validated['name']),
            'category' => $validated['category'],
            'transmission' => $validated['transmission'],
            'fuel_type' => $validated['fuel_type'],
            'seats' => (int) $validated['seats'],
            'luggage_capacity' => (int) $validated['luggage_capacity'],
            'has_ac' => $request->boolean('has_ac'),
            'driver_included' => $request->boolean('driver_included'),
            'price_per_day' => $validated['price_per_day'],
            'price_per_km' => ($validated['price_per_km'] ?? null) !== null && $validated['price_per_km'] !== ''
                ? $validated['price_per_km']
                : null,
            'base_location' => $validated['base_location'],
            'features' => $this->parseLines($validated['features_text'] ?? null),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            ...SeoPayload::extract($validated),
        ]);

        return redirect()
            ->route('admin.cabs.index')
            ->with('success', 'Cab vehicle created successfully.');
    }

    public function show(Cab $cab): View
    {
        $cab->loadCount('bookings');
        $recentBookings = $cab->bookings()->latest()->limit(5)->get();

        return view('admin.cabs.show', [
            'cab' => $cab,
            'recentBookings' => $recentBookings,
        ]);
    }

    public function edit(Cab $cab): View
    {
        return view('admin.cabs.edit', [
            'cab' => $cab,
        ]);
    }

    public function update(CabRequest $request, Cab $cab): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = MediaUrl::storeUpload(
            $request->file('image_file'),
            'cabs',
            $cab->image,
            $validated['image'] ?? null,
        );

        $cab->update([
            'name' => $validated['name'],
            'slug' => SlugGenerator::unique('cabs', $validated['slug'] ?? $validated['name'], $cab->id),
            'category' => $validated['category'],
            'transmission' => $validated['transmission'],
            'fuel_type' => $validated['fuel_type'],
            'seats' => (int) $validated['seats'],
            'luggage_capacity' => (int) $validated['luggage_capacity'],
            'has_ac' => $request->boolean('has_ac'),
            'driver_included' => $request->boolean('driver_included'),
            'price_per_day' => $validated['price_per_day'],
            'price_per_km' => ($validated['price_per_km'] ?? null) !== null && $validated['price_per_km'] !== ''
                ? $validated['price_per_km']
                : null,
            'base_location' => $validated['base_location'],
            'features' => $this->parseLines($validated['features_text'] ?? null),
            'description' => $validated['description'] ?? null,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            ...SeoPayload::extract($validated),
        ]);

        return redirect()
            ->route('admin.cabs.index')
            ->with('success', 'Cab vehicle updated successfully.');
    }

    public function destroy(Cab $cab): RedirectResponse
    {
        MediaUrl::deleteIfStored($cab->image);
        $cab->delete();

        return redirect()
            ->route('admin.cabs.index')
            ->with('success', 'Cab vehicle deleted successfully.');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        if ($request->isMethod('get')) {
            return redirect()->route('admin.cabs.index');
        }

        $action = $request->string('action')->trim()->toString();
        $ids = array_filter((array) $request->input('ids', []));

        if (empty($ids)) {
            return back()->with('error', 'Please select at least one cab vehicle.');
        }

        $cabs = Cab::query()->whereIn('id', $ids)->get();

        if ($action === 'activate') {
            Cab::query()->whereIn('id', $ids)->update(['is_active' => true]);

            return back()->with('success', count($cabs).' cab(s) activated.');
        }

        if ($action === 'deactivate') {
            Cab::query()->whereIn('id', $ids)->update(['is_active' => false]);

            return back()->with('success', count($cabs).' cab(s) deactivated.');
        }

        if ($action === 'feature') {
            Cab::query()->whereIn('id', $ids)->update(['is_featured' => true]);

            return back()->with('success', count($cabs).' cab(s) marked as featured.');
        }

        if ($action === 'trash') {
            $moved = 0;
            foreach ($cabs as $cab) {
                TrashItem::trash($cab, $request->user()?->id);
                $moved++;
            }

            return back()->with('success', $moved.' cab(s) moved to Trash.');
        }

        if ($action === 'delete') {
            foreach ($cabs as $cab) {
                MediaUrl::deleteIfStored($cab->image);
                $cab->delete();
            }

            return back()->with('success', count($cabs).' cab(s) deleted permanently.');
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
