<?php

use App\Models\PageSeo;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows admin to manage static page seo and renders it on public pages', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.seo.index'))
        ->assertOk()
        ->assertSee('Pages & SEO Management')
        ->assertSee('Tour Packages');

    $toursSeo = PageSeo::query()->where('page_key', 'tours')->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.seo.update', $toursSeo), [
            'meta_title' => 'Custom Himachal Tours SEO Title',
            'meta_description' => 'Custom meta description for Himachal tours catalog.',
            'meta_keywords' => 'himachal, spiti, manali',
            'og_title' => 'OG Himachal Tours',
            'robots' => 'index, nofollow',
        ])
        ->assertRedirect(route('admin.seo.index'));

    $this->get(route('tours.index'))
        ->assertOk()
        ->assertSee('<title>Custom Himachal Tours SEO Title</title>', false)
        ->assertSee('<meta name="description" content="Custom meta description for Himachal tours catalog.">', false)
        ->assertSee('<meta name="keywords" content="himachal, spiti, manali">', false)
        ->assertSee('<meta name="robots" content="index, nofollow">', false)
        ->assertSee('<meta property="og:title" content="OG Himachal Tours">', false);
});

it('saves and renders custom seo fields on dynamic tour crud and detail page', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.tours.store'), [
            'title' => 'Kinnaur Heritage Expedition',
            'price' => 24500,
            'duration_days' => 6,
            'rating' => 4.9,
            'summary' => 'Explore Kinnaur orchards and Chitkul.',
            'is_active' => '1',
            'meta_title' => 'Kinnaur Tour Package — Custom SEO',
            'meta_description' => 'Book Kinnaur Heritage Expedition with local guides.',
            'meta_keywords' => 'kinnaur, chitkul, sangla',
            'robots' => 'index, follow',
        ])
        ->assertRedirect(route('admin.tours.index'));

    $tour = Tour::query()->where('title', 'Kinnaur Heritage Expedition')->firstOrFail();

    $this->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('<title>Kinnaur Tour Package — Custom SEO</title>', false)
        ->assertSee('<meta name="description" content="Book Kinnaur Heritage Expedition with local guides.">', false)
        ->assertSee('<meta name="keywords" content="kinnaur, chitkul, sangla">', false)
        ->assertSee('"@type":"TouristTrip"', false);
});

it('generates xml sitemap with static and active dynamic urls', function (): void {
    $tour = Tour::factory()->create([
        'title' => 'Sitemap Spiti Tour',
        'is_active' => true,
    ]);

    $response = $this->get(route('sitemap'));

    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('application/xml');
    $response->assertSee(route('home'), false)
        ->assertSee(route('tours.index'), false)
        ->assertSee(route('tours.show', $tour), false);
});
