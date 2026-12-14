<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Cab;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\PlacementJob;
use App\Models\Tour;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('tours.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('cabs.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('hotels.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('destinations.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('gallery.index'), 'priority' => '0.6', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('contact.create'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('placements.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('privacy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        Tour::query()->active()->select(['slug', 'updated_at'])->each(function (Tour $tour) use (&$urls): void {
            $urls[] = [
                'loc' => route('tours.show', $tour),
                'lastmod' => $tour->updated_at?->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ];
        });

        Destination::query()->active()->select(['slug', 'updated_at'])->each(function (Destination $destination) use (&$urls): void {
            $urls[] = [
                'loc' => route('destinations.show', $destination),
                'lastmod' => $destination->updated_at?->toAtomString(),
                'priority' => '0.8',
                'changefreq' => 'weekly',
            ];
        });

        Cab::query()->active()->select(['slug', 'updated_at'])->each(function (Cab $cab) use (&$urls): void {
            $urls[] = [
                'loc' => route('cabs.show', $cab),
                'lastmod' => $cab->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'weekly',
            ];
        });

        Hotel::query()->active()->select(['slug', 'updated_at'])->each(function (Hotel $hotel) use (&$urls): void {
            $urls[] = [
                'loc' => route('hotels.show', $hotel),
                'lastmod' => $hotel->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'weekly',
            ];
        });

        BlogPost::query()->published()->select(['slug', 'updated_at'])->each(function (BlogPost $post) use (&$urls): void {
            $urls[] = [
                'loc' => route('blog.show', $post),
                'lastmod' => $post->updated_at?->toAtomString(),
                'priority' => '0.7',
                'changefreq' => 'monthly',
            ];
        });

        PlacementJob::query()->open()->select(['slug', 'updated_at'])->each(function (PlacementJob $job) use (&$urls): void {
            $urls[] = [
                'loc' => route('placements.show', $job),
                'lastmod' => $job->updated_at?->toAtomString(),
                'priority' => '0.6',
                'changefreq' => 'weekly',
            ];
        });

        $xml = view('sitemap', ['urls' => $urls])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
