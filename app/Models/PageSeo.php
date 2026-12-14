<?php

namespace App\Models;

use App\Support\MediaUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class PageSeo extends Model
{
    public const ROBOTS_OPTIONS = [
        'index, follow' => 'Index, Follow (Default)',
        'noindex, follow' => 'No Index, Follow',
        'index, nofollow' => 'Index, No Follow',
        'noindex, nofollow' => 'No Index, No Follow',
    ];

    protected $fillable = [
        'page_key',
        'page_name',
        'route_name',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'robots',
    ];

    /**
     * @return list<array<string, string>>
     */
    public static function defaultDefinitions(): array
    {
        return [
            [
                'page_key' => 'home',
                'page_name' => 'Home Page',
                'route_name' => 'home',
                'meta_title' => 'OmTravel — Curated Himachal Tour Packages, Cabs & Mountain Stays',
                'meta_description' => 'Explore handcrafted Himachal Pradesh tour packages, chauffeur-driven 4x4 cabs, boutique mountain stays, and Spiti & Manali expeditions with OmTravel.',
                'meta_keywords' => 'OmTravel, Himachal tour packages, Spiti Valley expedition, Manali tours, Shimla cab booking',
            ],
            [
                'page_key' => 'tours',
                'page_name' => 'Tour Packages',
                'route_name' => 'tours.index',
                'meta_title' => 'Handcrafted Himachal Tour Packages — OmTravel',
                'meta_description' => 'Browse curated Himachal Pradesh tour packages across Spiti Valley, Manali, Shimla, Kinnaur, Dharamshala, and Tirthan with verified local guides.',
                'meta_keywords' => 'Himachal tour packages, trekking tours, Spiti tours, Manali holiday packages',
            ],
            [
                'page_key' => 'cabs',
                'page_name' => 'Cab Fleet & Transfers',
                'route_name' => 'cabs.index',
                'meta_title' => 'Chauffeur-Driven Cabs & 4x4 Himalayan Transfers — OmTravel',
                'meta_description' => 'Book vetted hill drivers with Sedans, Innova Crysta, Scorpio 4x4, and Tempo Travellers for Shimla, Manali, Spiti, and Kinnaur.',
                'meta_keywords' => 'Himachal cab booking, Innova Crysta Manali, Spiti 4x4 cab, Shimla taxi',
            ],
            [
                'page_key' => 'hotels',
                'page_name' => 'Hotels & Mountain Stays',
                'route_name' => 'hotels.index',
                'meta_title' => 'Hotels, Resorts & Heritage Retreats in Himachal — OmTravel',
                'meta_description' => 'Reserve verified mountain chalets, heritage manors, heated Spiti glamping domes, and boutique hotels across Himachal Pradesh.',
                'meta_keywords' => 'Himachal hotels, Manali resorts, Spiti glamping, Shimla heritage hotels',
            ],
            [
                'page_key' => 'destinations',
                'page_name' => 'Destinations',
                'route_name' => 'destinations.index',
                'meta_title' => 'Himachal Destinations & Travel Guides — OmTravel',
                'meta_description' => 'Discover curated sanctuaries in Manali, Spiti Valley, Shimla, Kinnaur, Dharamshala, Kasol, Dalhousie, Khajjiar, and Tirthan Valley.',
                'meta_keywords' => 'Himachal destinations, Spiti Valley, Manali, Kinnaur, Dharamshala, Tirthan Valley',
            ],
            [
                'page_key' => 'gallery',
                'page_name' => 'Photography & Gallery',
                'route_name' => 'gallery.index',
                'meta_title' => 'Expedition Photography & Gallery — OmTravel',
                'meta_description' => 'View authentic field photography from our Himalayan expeditions across Spiti, Manali, Kinnaur, and Himachal valleys.',
                'meta_keywords' => 'Himachal travel gallery, Spiti photography, OmTravel expeditions',
            ],
            [
                'page_key' => 'blog',
                'page_name' => 'Travel Blog & Articles',
                'route_name' => 'blog.index',
                'meta_title' => 'Travel Blog, Guides & Field Chronicles — OmTravel',
                'meta_description' => 'Read expedition guides, seasonal travel tips, and cultural stories from our resident Himalayan specialists.',
                'meta_keywords' => 'Himachal travel blog, Spiti travel guide, Manali road trip tips',
            ],
            [
                'page_key' => 'contact',
                'page_name' => 'Contact Us',
                'route_name' => 'contact.create',
                'meta_title' => 'Contact Our Himachal Travel Specialists — OmTravel',
                'meta_description' => 'Speak directly with our local Manali, Shimla, and Spiti trip planners for custom tours, cab charters, and mountain stays.',
                'meta_keywords' => 'Contact OmTravel, Himachal trip planner, custom tour inquiry',
            ],
            [
                'page_key' => 'privacy',
                'page_name' => 'Privacy Policy',
                'route_name' => 'privacy',
                'meta_title' => 'Privacy Policy — OmTravel',
                'meta_description' => 'Learn how OmTravel collects, safeguards, and uses your personal information across bookings and inquiries.',
                'meta_keywords' => 'OmTravel privacy policy, data protection',
            ],
            [
                'page_key' => 'terms',
                'page_name' => 'Terms & Conditions',
                'route_name' => 'terms',
                'meta_title' => 'Terms & Conditions — OmTravel',
                'meta_description' => 'Review OmTravel booking terms, deposit guidelines, cancellation policies, and travel service conditions.',
                'meta_keywords' => 'OmTravel terms and conditions, booking policy',
            ],
            [
                'page_key' => 'placements',
                'page_name' => 'Placements Portal',
                'route_name' => 'placements.index',
                'meta_title' => 'Placements & Careers Portal — OmTravel',
                'meta_description' => 'Explore open positions, internships, and aviation, hospitality, and tourism careers with OmTravel Placement Cell.',
                'meta_keywords' => 'OmTravel placements, tourism jobs Himachal, hospitality careers',
            ],
            [
                'page_key' => 'placements_apply',
                'page_name' => 'Placements — Upload Resume',
                'route_name' => 'placements.apply',
                'meta_title' => 'Submit Resume & Apply — OmTravel Placements',
                'meta_description' => 'Upload your resume and apply for verified tourism, hospitality, and aviation roles through the OmTravel Placement Cell.',
                'meta_keywords' => 'upload resume, OmTravel placement application',
            ],
            [
                'page_key' => 'placements_track',
                'page_name' => 'Placements — Track Application',
                'route_name' => 'placements.track',
                'meta_title' => 'Track Placement Application — OmTravel',
                'meta_description' => 'Check the live status of your OmTravel placement application, shortlisting, and interview updates.',
                'meta_keywords' => 'track placement application, OmTravel careers',
            ],
        ];
    }

    public static function ensureDefaults(): void
    {
        if (! Schema::hasTable('page_seos')) {
            return;
        }

        foreach (self::defaultDefinitions() as $definition) {
            self::query()->firstOrCreate(
                ['page_key' => $definition['page_key']],
                array_merge($definition, ['robots' => 'index, follow'])
            );
        }
    }

    public static function forRoute(?string $routeName): ?self
    {
        if (! $routeName || ! Schema::hasTable('page_seos')) {
            return null;
        }

        return self::query()->where('route_name', $routeName)->first();
    }

    public function ogImageUrl(): string
    {
        return MediaUrl::resolve($this->og_image, '/images/himachal/spiti.jpg');
    }
}
