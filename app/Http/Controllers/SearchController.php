<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Cab;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request): JsonResponse|RedirectResponse
    {
        $query = trim((string) $request->query('q', ''));

        if (! $request->expectsJson()) {
            return redirect()->route('tours.index', $query !== '' ? ['search' => $query] : []);
        }

        $like = '%'.$query.'%';

        $tours = Tour::query()
            ->active()
            ->with('destination')
            ->when($query !== '', function (Builder $builder) use ($like): void {
                $builder->where(function (Builder $sub) use ($like): void {
                    $sub->where('title', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhere('summary', 'like', $like);
                });
            })
            ->ordered()
            ->limit(4)
            ->get()
            ->map(fn (Tour $tour): array => [
                'type' => 'Tour',
                'title' => $tour->title,
                'meta' => $tour->displayDuration().' • ₹'.number_format((float) $tour->price, 0),
                'image' => $tour->imageUrl(),
                'url' => route('tours.show', $tour),
            ])
            ->all();

        $destinations = Destination::query()
            ->when($query !== '', function (Builder $builder) use ($like): void {
                $builder->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('country', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Destination $destination): array => [
                'type' => 'Destination',
                'title' => $destination->name,
                'meta' => ($destination->country ?: 'Himachal Pradesh').' • '.$destination->displayListingsCount(),
                'image' => $destination->imageUrl(),
                'url' => route('destinations.show', $destination),
            ])
            ->all();

        $cabs = Cab::query()
            ->active()
            ->when($query !== '', function (Builder $builder) use ($like): void {
                $builder->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('base_location', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Cab $cab): array => [
                'type' => 'Cab',
                'title' => $cab->name,
                'meta' => $cab->base_location.' • ₹'.number_format((float) $cab->price_per_day, 0).'/day',
                'image' => $cab->imageUrl(),
                'url' => route('cabs.show', $cab),
            ])
            ->all();

        $hotels = Hotel::query()
            ->active()
            ->when($query !== '', function (Builder $builder) use ($like): void {
                $builder->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('location', 'like', $like)
                        ->orWhere('room_type', 'like', $like)
                        ->orWhere('summary', 'like', $like);
                });
            })
            ->ordered()
            ->limit(3)
            ->get()
            ->map(fn (Hotel $hotel): array => [
                'type' => 'Hotel',
                'title' => $hotel->name,
                'meta' => $hotel->location.' • ₹'.number_format((float) $hotel->price_per_night, 0).'/night',
                'image' => $hotel->imageUrl(),
                'url' => route('hotels.show', $hotel),
            ])
            ->all();

        $posts = $query !== ''
            ? BlogPost::query()
                ->published()
                ->where(function (Builder $sub) use ($like): void {
                    $sub->where('title', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhere('excerpt', 'like', $like);
                })
                ->latest('published_at')
                ->limit(2)
                ->get()
                ->map(fn (BlogPost $post): array => [
                    'type' => 'Article',
                    'title' => $post->title,
                    'meta' => ($post->category ?? 'Travel Guide').' • '.$post->read_time,
                    'image' => $post->imageUrl(),
                    'url' => route('blog.show', $post),
                ])
                ->all()
            : [];

        $items = array_merge($tours, $destinations, $cabs, $hotels, $posts);

        return response()->json([
            'query' => $query,
            'total' => count($items),
            'items' => $items,
        ]);
    }
}
