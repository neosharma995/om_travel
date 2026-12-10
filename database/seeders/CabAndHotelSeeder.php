<?php

namespace Database\Seeders;

use App\Models\Cab;
use App\Models\CabBooking;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\Tour;
use App\Models\User;
use Illuminate\Database\Seeder;

class CabAndHotelSeeder extends Seeder
{
    /**
     * Seed realistic Himachal Pradesh cab fleet, hotel stays, and sample customer bookings.
     */
    public function run(): void
    {
        $cabs = [
            [
                'name' => 'Toyota Innova Crysta Alpine',
                'slug' => 'toyota-innova-crysta-alpine',
                'category' => 'suv',
                'transmission' => 'manual',
                'fuel_type' => 'diesel',
                'seats' => 6,
                'luggage_capacity' => 5,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 4200.00,
                'price_per_km' => 19.00,
                'base_location' => 'Shimla / Chandigarh',
                'features' => ['Captain Seats', 'Roof Carrier', 'Dual Climate AC', 'Mountain Experienced Driver', 'First Aid & Oxygen Can'],
                'description' => 'Our most requested family mountain cruiser across Shimla, Manali, Dharamshala, and Kinnaur circuits with generous legroom, luggage rack, and hill-certified chauffeurs.',
                'image' => '/images/cabs/innova-crysta.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Mahindra Scorpio-N 4x4 Expedition',
                'slug' => 'mahindra-scorpio-n-4x4-expedition',
                'category' => '4x4',
                'transmission' => 'manual',
                'fuel_type' => 'diesel',
                'seats' => 6,
                'luggage_capacity' => 4,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 5400.00,
                'price_per_km' => 24.00,
                'base_location' => 'Manali / Kaza',
                'features' => ['4WD Snow Chains Ready', 'High Ground Clearance', 'Hill Descent Control', 'Heavy Roof Rack', 'Spiti Permit Assistance'],
                'description' => 'Purpose-built 4x4 high-altitude expedition SUV engineered for Kunzum Pass, Atal Tunnel, Chandratal Lake, and winter snow drives in Spiti & Lahaul.',
                'image' => '/images/cabs/scorpio-4x4.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Maruti Suzuki Dzire Touring Sedan',
                'slug' => 'maruti-suzuki-dzire-touring-sedan',
                'category' => 'sedan',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'seats' => 4,
                'luggage_capacity' => 3,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 2600.00,
                'price_per_km' => 13.00,
                'base_location' => 'Shimla / Kalka',
                'features' => ['AC Cabin', 'Boot Carrier', 'Kalka Station Pickup', 'Local Chauffeur', 'GPS Tracked'],
                'description' => 'Ideal budget-friendly sedan for couples and solo travelers booking Shimla local sightseeing, Kufri trips, Chandigarh airport drops, and Kangra valley transfers.',
                'image' => '/images/cabs/dzire-sedan.jpg',
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Force Urbania 14-Seater Tempo Traveller',
                'slug' => 'force-urbania-14-seater-tempo-traveller',
                'category' => 'tempo_traveller',
                'transmission' => 'manual',
                'fuel_type' => 'diesel',
                'seats' => 14,
                'luggage_capacity' => 14,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 7500.00,
                'price_per_km' => 32.00,
                'base_location' => 'Chandigarh / Manali',
                'features' => ['Individual Reclining Seats', 'USB Charging Every Row', 'Panoramic Windows', 'PA Mic System', 'Deep Rear Boot'],
                'description' => 'Spacious luxury group coach designed for college groups, corporate offsites, and extended family tours covering Shimla, Kasol, Manali, and Dalhousie.',
                'image' => '/images/cabs/tempo-traveller.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Toyota Fortuner 4x4 Signature',
                'slug' => 'toyota-fortuner-4x4-signature',
                'category' => 'luxury',
                'transmission' => 'automatic',
                'fuel_type' => 'diesel',
                'seats' => 6,
                'luggage_capacity' => 5,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 9200.00,
                'price_per_km' => 40.00,
                'base_location' => 'Shimla / Dharamshala',
                'features' => ['Leather Interior', '4x4 All-Terrain', 'Chauffeur in Uniform', 'Complimentary Mineral Water', 'Priority Airport Lounge Pickup'],
                'description' => 'Flagship executive SUV combining effortless highway poise with authentic 4WD capability for VIP family holidays and boutique resort transfers.',
                'image' => '/images/cabs/fortuner-luxury.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Maruti Ertiga 6-Seater Hill Tourer',
                'slug' => 'maruti-ertiga-6-seater-hill-tourer',
                'category' => 'suv',
                'transmission' => 'manual',
                'fuel_type' => 'petrol',
                'seats' => 6,
                'luggage_capacity' => 4,
                'has_ac' => true,
                'driver_included' => true,
                'price_per_day' => 3400.00,
                'price_per_km' => 16.00,
                'base_location' => 'Dharamshala / Pathankot',
                'features' => ['Roof Luggage Carrier', 'Rear AC Vents', 'Smooth Suspension', 'Pathankot / Gaggal Pickup'],
                'description' => 'Smart, economical MPV suited for small families exploring McLeod Ganj, Bir Billing, Khajjiar, and Dalhousie with smooth hill handling.',
                'image' => '/images/cabs/ertiga-mpv.jpg',
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        $cabModels = [];
        foreach ($cabs as $cabData) {
            $cabModels[$cabData['slug']] = Cab::query()->updateOrCreate(
                ['slug' => $cabData['slug']],
                $cabData
            );
        }

        $destinations = Destination::query()->pluck('id', 'slug');

        $hotels = [
            [
                'destination_id' => $destinations['manali'] ?? null,
                'name' => 'Deodar Crest Mountain Resort',
                'slug' => 'deodar-crest-mountain-resort',
                'property_type' => 'resort',
                'star_rating' => 5,
                'location' => 'Old Manali & Naggar Road, Manali',
                'room_type' => 'Cedar Balcony Suite',
                'price_per_night' => 6800.00,
                'max_guests_per_room' => 3,
                'amenities' => ['Heated Wooden Floors', 'Snow Peak Balcony', 'Himachali Fine Dining', 'Bonfire Lawn', 'Spa & Sauna', 'Free Valet Parking'],
                'summary' => 'Perched amidst towering cedar forests with panoramic Beas Valley views, private timber balconies, and warm Himachali hospitality.',
                'description' => "Set quietly above Old Manali orchards, Deodar Crest Mountain Resort blends stone-and-pine architecture with crisp modern luxury.\n\nWake up to sunlit snow peaks from floor-to-ceiling windows, enjoy freshly baked Himachali Siddu at breakfast, and unwind beside our evening courtyard firepit after a day around Rohtang or Solang Valley.",
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'image' => '/images/hotels/deodar-resort-manali.jpg',
                'rating' => 4.9,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'destination_id' => $destinations['shimla'] ?? null,
                'name' => 'Viceregal Heritage Manor',
                'slug' => 'viceregal-heritage-manor',
                'property_type' => 'heritage_stay',
                'star_rating' => 5,
                'location' => 'Chotta Shimla & Jakhoo Ridge, Shimla',
                'room_type' => 'Heritage Valley King',
                'price_per_night' => 7400.00,
                'max_guests_per_room' => 3,
                'amenities' => ['Victorian Veranda', 'Fireplace Lounge', 'Mall Road Shuttle', 'Colonial Tearoom', '24x7 Heating', 'Concierge Desk'],
                'summary' => 'Restored 1920s Himalayan manor overlooking deodar slopes with crackling fireplaces and effortless access to The Ridge.',
                'description' => "Viceregal Heritage Manor preserves Shimla's classic hillside elegance with teakwood paneling, brass fixtures, and sun-drenched glass verandas.\n\nGuests enjoy serene pine walks minutes away from Mall Road, curated high tea on the terrace, and complimentary pickup from Kalka–Shimla railway station.",
                'check_in_time' => '2:00 PM',
                'check_out_time' => '11:00 AM',
                'image' => '/images/hotels/heritage-manor-shimla.jpg',
                'rating' => 4.9,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'destination_id' => $destinations['dharamshala'] ?? null,
                'name' => 'Dhauladhar Cloudview Boutique Hotel',
                'slug' => 'dhauladhar-cloudview-boutique-hotel',
                'property_type' => 'boutique_hotel',
                'star_rating' => 4,
                'location' => 'Dharamkot Upper Ridge, McLeod Ganj',
                'room_type' => 'Dhauladhar Panorama Room',
                'price_per_night' => 4600.00,
                'max_guests_per_room' => 3,
                'amenities' => ['Rooftop Cafe', 'High-Speed Fiber Wi-Fi', 'Yoga Deck', 'Gaggal Airport Transfers', 'Electric Kettle & Herbal Tea'],
                'summary' => 'Intimate hillside stay facing the Dhauladhar massif with a sunlit rooftop cafe and serene monastery walking trails.',
                'description' => "Located on a quiet pine trail above McLeod Ganj, Dhauladhar Cloudview offers uninterrupted snow-ridge views right from your bed.\n\nIdeal for slow travelers, digital nomads, and couples looking for calm mornings before exploring Bhagsunag, Triund base trails, and Kangra tea estates.",
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'image' => '/images/hotels/dhauladhar-boutique.jpg',
                'rating' => 4.8,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'destination_id' => $destinations['spiti-valley'] ?? null,
                'name' => 'Kaza Skycrest Heated Glamping & Lodge',
                'slug' => 'kaza-skycrest-heated-glamping-lodge',
                'property_type' => 'mountain_camp',
                'star_rating' => 4,
                'location' => 'Rangrik Riverside, Kaza, Spiti Valley',
                'room_type' => 'Thermal Insulated Dome Suite',
                'price_per_night' => 5500.00,
                'max_guests_per_room' => 2,
                'amenities' => ['Stargazing Roof Window', 'Thermal Electric Blankets', 'In-House Oxygen Support', 'Spitian Kitchen', 'Hot Solar Showers'],
                'summary' => 'Stargazing alpine domes and stone cottages crafted for high-altitude comfort across Kaza, Key Monastery, and Chandratal routes.',
                'description' => "Built for cold-desert resilience without sacrificing warmth, Kaza Skycrest welcomes road-trippers with triple-insulated suites, hot water bottles, and oxygen readiness.\n\nSpend clear Himalayan nights under the Milky Way before setting off for Key Monastery, Hikkim, and Langza.",
                'check_in_time' => '12:00 PM',
                'check_out_time' => '10:00 AM',
                'image' => '/images/hotels/spiti-glamping-dome.jpg',
                'rating' => 4.8,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'destination_id' => $destinations['kasol'] ?? ($destinations['tirthan-valley'] ?? null),
                'name' => 'Parvati Whisper Riverside Cottages',
                'slug' => 'parvati-whisper-riverside-cottages',
                'property_type' => 'resort',
                'star_rating' => 4,
                'location' => 'Choj Bridge Riverside, Kasol & Jibhi',
                'room_type' => 'Riverside Glass Chalet',
                'price_per_night' => 4200.00,
                'max_guests_per_room' => 3,
                'amenities' => ['Private River Deck', 'Wood-Fired Cafe', 'Bonfire Nights', 'Guided Pine Walks', 'Private Parking'],
                'summary' => 'Handcrafted cedar chalets beside the rushing Parvati river offering acoustic calm, riverside dining, and trail access.',
                'description' => "Fall asleep to glacier river rapids in thoughtfully spaced cedar chalets tucked away from Kasol bazaar crowds.\n\nPerfect base for Kheerganga treks, Tosh village day trips, and quiet Tirthan trout valley excursions.",
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'image' => '/images/hotels/parvati-riverside-cottages.jpg',
                'rating' => 4.7,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'destination_id' => $destinations['khajjiar'] ?? ($destinations['dalhousie'] ?? null),
                'name' => 'Khajjiar Meadow Pine Retreat',
                'slug' => 'khajjiar-meadow-pine-retreat',
                'property_type' => 'boutique_hotel',
                'star_rating' => 4,
                'location' => 'Kalatop Forest Edge, Khajjiar',
                'room_type' => 'Pine Grove Family Suite',
                'price_per_night' => 4900.00,
                'max_guests_per_room' => 4,
                'amenities' => ['Interconnecting Family Rooms', 'Garden Lawn', 'Kid-Friendly Play Corner', 'Heated Bedrooms', 'Free Wi-Fi'],
                'summary' => 'Peaceful family-friendly retreat bordered by Kalatop Wildlife Sanctuary and five minutes from Khajjiar meadow.',
                'description' => "Surrounded by untouched cedar woods on the road linking Dalhousie and Khajjiar, this serene retreat offers spacious family suites and crisp mountain air.\n\nEnjoy morning birdwatching walks along Kalatop ridge and afternoon picnics overlooking Mini Switzerland.",
                'check_in_time' => '1:00 PM',
                'check_out_time' => '11:00 AM',
                'image' => '/images/hotels/khajjiar-pine-retreat.jpg',
                'rating' => 4.8,
                'is_featured' => false,
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        $hotelModels = [];
        foreach ($hotels as $hotelData) {
            $hotelModels[$hotelData['slug']] = Hotel::query()->updateOrCreate(
                ['slug' => $hotelData['slug']],
                $hotelData
            );
        }

        $tourMappings = [
            'spiti-valley-high-altitude-expedition' => [
                'cabs' => ['mahindra-scorpio-n-4x4-expedition', 'toyota-fortuner-4x4-signature', 'force-urbania-14-seater-tempo-traveller'],
                'hotels' => ['kaza-skycrest-heated-glamping-lodge'],
            ],
            'manali-rohtang-pass-alpine-escape' => [
                'cabs' => ['toyota-innova-crysta-alpine', 'mahindra-scorpio-n-4x4-expedition', 'maruti-ertiga-6-seater-hill-tourer'],
                'hotels' => ['deodar-crest-mountain-resort'],
            ],
            'shimla-colonial-heritage-toy-train' => [
                'cabs' => ['maruti-suzuki-dzire-touring-sedan', 'toyota-innova-crysta-alpine', 'toyota-fortuner-4x4-signature'],
                'hotels' => ['viceregal-heritage-manor'],
            ],
            'dharamshala-mcleodganj-spiritual-retreat' => [
                'cabs' => ['toyota-innova-crysta-alpine', 'maruti-ertiga-6-seater-hill-tourer', 'maruti-suzuki-dzire-touring-sedan'],
                'hotels' => ['dhauladhar-cloudview-boutique-hotel'],
            ],
            'kasol-kheerganga-trekking-odyssey' => [
                'cabs' => ['mahindra-scorpio-n-4x4-expedition', 'toyota-innova-crysta-alpine', 'force-urbania-14-seater-tempo-traveller'],
                'hotels' => ['parvati-whisper-riverside-cottages', 'deodar-crest-mountain-resort'],
            ],
            'bir-billing-paragliding-tibetan-culture' => [
                'cabs' => ['maruti-ertiga-6-seater-hill-tourer', 'maruti-suzuki-dzire-touring-sedan', 'toyota-innova-crysta-alpine'],
                'hotels' => ['dhauladhar-cloudview-boutique-hotel'],
            ],
            'kinnaur-sangla-kalpa-odyssey' => [
                'cabs' => ['mahindra-scorpio-n-4x4-expedition', 'toyota-innova-crysta-alpine', 'toyota-fortuner-4x4-signature'],
                'hotels' => ['viceregal-heritage-manor', 'kaza-skycrest-heated-glamping-lodge'],
            ],
            'dalhousie-khajjiar-mini-switzerland-tour' => [
                'cabs' => ['maruti-ertiga-6-seater-hill-tourer', 'toyota-innova-crysta-alpine', 'maruti-suzuki-dzire-touring-sedan'],
                'hotels' => ['khajjiar-meadow-pine-retreat'],
            ],
            'tirthan-valley-great-himalayan-national-park' => [
                'cabs' => ['toyota-innova-crysta-alpine', 'mahindra-scorpio-n-4x4-expedition'],
                'hotels' => ['parvati-whisper-riverside-cottages'],
            ],
        ];

        foreach ($tourMappings as $tourSlug => $mapping) {
            $tour = Tour::query()->where('slug', $tourSlug)->first();
            if (! $tour) {
                continue;
            }

            $cabSync = [];
            foreach ($mapping['cabs'] as $order => $cabSlug) {
                if (isset($cabModels[$cabSlug])) {
                    $cabSync[$cabModels[$cabSlug]->id] = ['sort_order' => $order + 1];
                }
            }
            if ($cabSync !== []) {
                $tour->cabs()->sync($cabSync);
            }

            $hotelSync = [];
            foreach ($mapping['hotels'] as $order => $hotelSlug) {
                if (isset($hotelModels[$hotelSlug])) {
                    $hotelSync[$hotelModels[$hotelSlug]->id] = ['sort_order' => $order + 1];
                }
            }
            if ($hotelSync !== []) {
                $tour->hotels()->sync($hotelSync);
            }
        }

        $customer = User::query()->where('email', 'customer@omtravel.com')->first();

        if ($customer && CabBooking::query()->count() === 0 && isset($cabModels['toyota-innova-crysta-alpine'], $cabModels['mahindra-scorpio-n-4x4-expedition'])) {
            CabBooking::query()->create([
                'cab_id' => $cabModels['toyota-innova-crysta-alpine']->id,
                'user_id' => $customer->id,
                'booking_code' => CabBooking::generateBookingCode(),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => '+91 98765 43210',
                'trip_type' => 'round_trip',
                'pickup_location' => 'Chandigarh Airport (IXC)',
                'dropoff_location' => 'Shimla & Manali Circuit',
                'pickup_date' => now()->addDays(12)->toDateString(),
                'return_date' => now()->addDays(15)->toDateString(),
                'pickup_time' => '09:30 AM',
                'passengers' => 4,
                'days_count' => 4,
                'total_price' => 16800.00,
                'special_requests' => 'Need roof carrier for 4 large trolley bags.',
                'status' => 'confirmed',
                'assigned_driver_name' => 'Rakesh Thakur',
                'assigned_driver_phone' => '+91 98160 11223',
                'vehicle_number' => 'HP 01A 4820',
                'admin_notes' => 'Assigned senior Shimla-Manali highway chauffeur with winter kit.',
            ]);

            CabBooking::query()->create([
                'cab_id' => $cabModels['mahindra-scorpio-n-4x4-expedition']->id,
                'user_id' => $customer->id,
                'booking_code' => CabBooking::generateBookingCode(),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => '+91 98765 43210',
                'trip_type' => 'one_way',
                'pickup_location' => 'Manali Mall Road',
                'dropoff_location' => 'Kaza Main Bazaar, Spiti',
                'pickup_date' => now()->addDays(28)->toDateString(),
                'return_date' => null,
                'pickup_time' => '07:00 AM',
                'passengers' => 3,
                'days_count' => 1,
                'total_price' => 5400.00,
                'special_requests' => 'Early Atal Tunnel crossing preferred.',
                'status' => 'pending',
            ]);
        }

        if ($customer && HotelBooking::query()->count() === 0 && isset($hotelModels['deodar-crest-mountain-resort'], $hotelModels['viceregal-heritage-manor'])) {
            HotelBooking::query()->create([
                'hotel_id' => $hotelModels['deodar-crest-mountain-resort']->id,
                'user_id' => $customer->id,
                'booking_code' => HotelBooking::generateBookingCode(),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => '+91 98765 43210',
                'check_in_date' => now()->addDays(14)->toDateString(),
                'check_out_date' => now()->addDays(17)->toDateString(),
                'nights_count' => 3,
                'rooms_count' => 1,
                'guests_count' => 2,
                'meal_plan' => 'half_board',
                'total_price' => 24600.00,
                'special_requests' => 'High-floor room facing pine slopes for anniversary trip.',
                'status' => 'confirmed',
                'room_allocation' => 'Suite 304 (Deodar Ridge Wing)',
                'admin_notes' => 'Complimentary floral welcome and candlelit dinner voucher added.',
            ]);

            HotelBooking::query()->create([
                'hotel_id' => $hotelModels['viceregal-heritage-manor']->id,
                'user_id' => $customer->id,
                'booking_code' => HotelBooking::generateBookingCode(),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
                'customer_phone' => '+91 98765 43210',
                'check_in_date' => now()->addDays(31)->toDateString(),
                'check_out_date' => now()->addDays(33)->toDateString(),
                'nights_count' => 2,
                'rooms_count' => 1,
                'guests_count' => 2,
                'meal_plan' => 'breakfast_included',
                'total_price' => 16000.00,
                'special_requests' => 'Quiet garden-facing room if available.',
                'status' => 'pending',
            ]);
        }
    }
}
