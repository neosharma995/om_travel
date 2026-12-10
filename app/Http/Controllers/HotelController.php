<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HotelController extends Controller
{
    public function index(Request $request): View
    {
        $destinationSlug = $request->string('destination')->trim()->toString();
        $propertyType = $request->string('property_type')->trim()->toString();
        $starRating = $request->input('star_rating');
        $maxPrice = $request->input('max_price');
        $search = $request->string('search')->trim()->toString();

        $hotels = Hotel::query()
            ->active()
            ->with('destination')
            ->when($destinationSlug !== '', function (Builder $query) use ($destinationSlug): void {
                $query->whereHas('destination', fn (Builder $sub): Builder => $sub->where('slug', $destinationSlug));
            })
            ->when($propertyType !== '', fn (Builder $query): Builder => $query->where('property_type', $propertyType))
            ->when(is_numeric($starRating) && (int) $starRating > 0, fn (Builder $query): Builder => $query->where('star_rating', '>=', (int) $starRating))
            ->when(is_numeric($maxPrice) && (float) $maxPrice > 0, fn (Builder $query): Builder => $query->where('price_per_night', '<=', (float) $maxPrice))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', '%'.$search.'%')
                        ->orWhere('location', 'like', '%'.$search.'%')
                        ->orWhere('room_type', 'like', '%'.$search.'%')
                        ->orWhere('summary', 'like', '%'.$search.'%');
                });
            })
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('website.hotels.index', [
            'hotels' => $hotels,
            'destinations' => Destination::query()->active()->ordered()->get(),
            'propertyTypes' => Hotel::PROPERTY_TYPES,
            'filters' => [
                'destination' => $destinationSlug,
                'property_type' => $propertyType,
                'star_rating' => is_numeric($starRating) ? $starRating : '',
                'max_price' => is_numeric($maxPrice) ? $maxPrice : '',
                'search' => $search,
            ],
        ]);
    }

    public function show(Hotel $hotel): View
    {
        abort_unless($hotel->is_active, 404);

        $hotel->load('destination');

        $relatedHotels = Hotel::query()
            ->active()
            ->with('destination')
            ->whereKeyNot($hotel->id)
            ->ordered()
            ->limit(3)
            ->get();

        return view('website.hotels.show', [
            'hotel' => $hotel,
            'relatedHotels' => $relatedHotels,
            'mealPlans' => HotelBooking::MEAL_PLANS,
            'mealSupplements' => HotelBooking::MEAL_SUPPLEMENTS,
        ]);
    }
}
