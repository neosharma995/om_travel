<?php

namespace App\Http\Controllers;

use App\Models\Cab;
use App\Models\CabBooking;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CabController extends Controller
{
    public function index(Request $request): View
    {
        $category = $request->string('category')->trim()->toString();
        $location = $request->string('location')->trim()->toString();
        $seats = $request->input('seats');
        $maxPrice = $request->input('max_price');
        $search = $request->string('search')->trim()->toString();

        $cabs = Cab::query()
            ->active()
            ->when($category !== '', fn (Builder $query): Builder => $query->where('category', $category))
            ->when($location !== '', fn (Builder $query): Builder => $query->where('base_location', 'like', '%'.$location.'%'))
            ->when(is_numeric($seats) && (int) $seats > 0, fn (Builder $query): Builder => $query->where('seats', '>=', (int) $seats))
            ->when(is_numeric($maxPrice) && (float) $maxPrice > 0, fn (Builder $query): Builder => $query->where('price_per_day', '<=', (float) $maxPrice))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', '%'.$search.'%')
                        ->orWhere('base_location', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->ordered()
            ->paginate(9)
            ->withQueryString();

        return view('website.cabs.index', [
            'cabs' => $cabs,
            'categories' => Cab::CATEGORIES,
            'filters' => [
                'category' => $category,
                'location' => $location,
                'seats' => is_numeric($seats) ? $seats : '',
                'max_price' => is_numeric($maxPrice) ? $maxPrice : '',
                'search' => $search,
            ],
        ]);
    }

    public function show(Cab $cab): View
    {
        abort_unless($cab->is_active, 404);

        $relatedCabs = Cab::query()
            ->active()
            ->whereKeyNot($cab->id)
            ->ordered()
            ->limit(3)
            ->get();

        return view('website.cabs.show', [
            'cab' => $cab,
            'relatedCabs' => $relatedCabs,
            'tripTypes' => CabBooking::TRIP_TYPES,
        ]);
    }
}
