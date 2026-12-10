<?php

use App\Models\Booking;
use App\Models\Cab;
use App\Models\CabBooking;
use App\Models\Destination;
use App\Models\Hotel;
use App\Models\HotelBooking;
use App\Models\Tour;
use App\Models\TrashItem;
use App\Models\User;

test('public cabs and hotels pages list active inventory and filter accurately', function () {
    $manali = Destination::factory()->create(['name' => 'Manali', 'slug' => 'manali-test', 'is_active' => true]);
    $shimla = Destination::factory()->create(['name' => 'Shimla', 'slug' => 'shimla-test', 'is_active' => true]);

    Cab::factory()->create(['name' => 'Innova Alpine SUV', 'category' => 'suv', 'seats' => 6, 'price_per_day' => 4200, 'is_active' => true]);
    Cab::factory()->create(['name' => 'Dzire Sedan', 'category' => 'sedan', 'seats' => 4, 'price_per_day' => 2500, 'is_active' => true]);
    $inactiveCab = Cab::factory()->create(['name' => 'Hidden Tempo', 'category' => 'tempo_traveller', 'is_active' => false]);

    Hotel::factory()->create(['destination_id' => $manali->id, 'name' => 'Deodar Crest Resort', 'property_type' => 'resort', 'star_rating' => 5, 'price_per_night' => 6500, 'is_active' => true]);
    Hotel::factory()->create(['destination_id' => $shimla->id, 'name' => 'Ridge Budget Stay', 'property_type' => 'boutique_hotel', 'star_rating' => 3, 'price_per_night' => 3200, 'is_active' => true]);
    $inactiveHotel = Hotel::factory()->create(['name' => 'Closed Palace', 'is_active' => false]);

    $this->get(route('cabs.index', ['category' => 'suv', 'seats' => 6]))
        ->assertOk()
        ->assertSee('Innova Alpine SUV')
        ->assertDontSee('Dzire Sedan')
        ->assertDontSee('Hidden Tempo');

    $this->get(route('hotels.index', ['destination' => $manali->slug, 'star_rating' => 5]))
        ->assertOk()
        ->assertSee('Deodar Crest Resort')
        ->assertDontSee('Ridge Budget Stay')
        ->assertDontSee('Closed Palace');

    $this->get(route('cabs.show', $inactiveCab))->assertNotFound();
    $this->get(route('hotels.show', $inactiveHotel))->assertNotFound();
});

test('homepage navbar displays cabs and hotels links without tailwindcss', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('cabs.index'), false)
        ->assertSee(route('hotels.index'), false)
        ->assertDontSee('tailwindcss');
});

test('public cab booking calculates multi day fare on server and validates capacity', function () {
    $cab = Cab::factory()->create([
        'name' => 'Scorpio 4x4 Expedition',
        'seats' => 5,
        'price_per_day' => 5000,
        'is_active' => true,
    ]);

    $pickup = now()->addDays(4)->toDateString();
    $return = now()->addDays(6)->toDateString(); // 3 inclusive days

    $this->post(route('cabs.book', $cab), [
        'customer_name' => 'Rohit Negi',
        'customer_email' => 'rohit@example.com',
        'customer_phone' => '+91 98765 00001',
        'trip_type' => 'round_trip',
        'pickup_location' => 'Manali',
        'dropoff_location' => 'Kaza',
        'pickup_date' => $pickup,
        'return_date' => $return,
        'pickup_time' => '07:00 AM',
        'passengers' => 4,
    ])->assertRedirect()
        ->assertSessionHas('booking_success');

    $booking = CabBooking::query()->firstOrFail();
    expect($booking->days_count)->toBe(3)
        ->and((float) $booking->total_price)->toBe(15000.0)
        ->and($booking->status)->toBe('pending')
        ->and($booking->booking_code)->toStartWith('CAB-');

    $this->post(route('cabs.book', $cab), [
        'customer_name' => 'Overload Group',
        'customer_email' => 'group@example.com',
        'customer_phone' => '+91 98765 00002',
        'trip_type' => 'one_way',
        'pickup_location' => 'Shimla',
        'dropoff_location' => 'Manali',
        'pickup_date' => $pickup,
        'passengers' => 8,
    ])->assertSessionHasErrors('passengers');
});

test('public hotel booking calculates nights rooms and meal supplements server side', function () {
    $hotel = Hotel::factory()->create([
        'name' => 'Snowpeak Manor',
        'price_per_night' => 4000,
        'is_active' => true,
    ]);

    $checkIn = now()->addDays(5)->toDateString();
    $checkOut = now()->addDays(8)->toDateString(); // 3 nights

    $this->post(route('hotels.book', $hotel), [
        'customer_name' => 'Ananya Verma',
        'customer_email' => 'ananya@example.com',
        'customer_phone' => '+91 98111 22334',
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'rooms_count' => 2,
        'guests_count' => 4,
        'meal_plan' => 'half_board', // +1400/rm/nt => (4000 + 1400) * 3 * 2 = 32400
    ])->assertRedirect()
        ->assertSessionHas('booking_success');

    $booking = HotelBooking::query()->firstOrFail();
    expect($booking->nights_count)->toBe(3)
        ->and((float) $booking->total_price)->toBe(32400.0)
        ->and($booking->status)->toBe('pending')
        ->and($booking->booking_code)->toStartWith('HTL-');
});

test('customers manage only their own cab and hotel bookings', function () {
    $customer = User::factory()->create(['is_admin' => false]);
    $other = User::factory()->create(['is_admin' => false]);

    $cabBooking = CabBooking::factory()->create([
        'user_id' => $customer->id,
        'status' => 'pending',
    ]);
    $otherCabBooking = CabBooking::factory()->create([
        'user_id' => $other->id,
        'status' => 'pending',
    ]);

    $hotelBooking = HotelBooking::factory()->create([
        'user_id' => $customer->id,
        'status' => 'pending',
    ]);
    $confirmedHotelBooking = HotelBooking::factory()->create([
        'user_id' => $customer->id,
        'status' => 'confirmed',
        'room_allocation' => 'Suite 201',
    ]);

    $this->actingAs($customer)
        ->get(route('customer.dashboard'))
        ->assertOk()
        ->assertSee('Suite 201');

    $this->actingAs($customer)
        ->get(route('customer.cab-bookings.index'))
        ->assertOk()
        ->assertSee($cabBooking->booking_code)
        ->assertDontSee($otherCabBooking->booking_code);

    $this->actingAs($customer)
        ->get(route('customer.hotel-bookings.index'))
        ->assertOk()
        ->assertSee($hotelBooking->booking_code)
        ->assertSee('Suite 201');

    $this->actingAs($customer)
        ->post(route('customer.cab-bookings.cancel', $otherCabBooking))
        ->assertForbidden();

    $this->actingAs($customer)
        ->post(route('customer.cab-bookings.cancel', $cabBooking))
        ->assertRedirect();
    expect($cabBooking->fresh()->status)->toBe('cancelled');

    $this->actingAs($customer)
        ->post(route('customer.hotel-bookings.cancel', $confirmedHotelBooking))
        ->assertSessionHas('error');
    expect($confirmedHotelBooking->fresh()->status)->toBe('confirmed');
});

test('admins manage cab fleet hotel properties bookings and trash recovery while non admins are forbidden', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $user = User::factory()->create(['is_admin' => false]);

    $this->actingAs($user)->get(route('admin.cabs.index'))->assertForbidden();
    $this->actingAs($user)->get(route('admin.hotels.index'))->assertForbidden();

    $this->actingAs($admin)->post(route('admin.cabs.store'), [
        'name' => 'Hill Cruiser SUV',
        'category' => 'suv',
        'transmission' => 'manual',
        'fuel_type' => 'diesel',
        'seats' => 6,
        'luggage_capacity' => 4,
        'has_ac' => '1',
        'driver_included' => '1',
        'price_per_day' => 4100,
        'base_location' => 'Shimla',
        'features_text' => "Roof Carrier\nSnow Chains",
        'is_active' => '1',
    ])->assertRedirect(route('admin.cabs.index'));

    $cab = Cab::query()->where('name', 'Hill Cruiser SUV')->firstOrFail();
    expect($cab->features)->toBe(['Roof Carrier', 'Snow Chains']);

    $cabBooking = CabBooking::factory()->create(['cab_id' => $cab->id, 'status' => 'pending']);

    $this->actingAs($admin)->put(route('admin.cab-bookings.update', $cabBooking), [
        'status' => 'confirmed',
        'assigned_driver_name' => 'Rakesh Thakur',
        'assigned_driver_phone' => '+91 98160 11223',
        'vehicle_number' => 'HP 01A 9988',
        'admin_notes' => 'Dispatched early.',
    ])->assertRedirect(route('admin.cab-bookings.show', $cabBooking));

    expect($cabBooking->fresh()->assigned_driver_name)->toBe('Rakesh Thakur')
        ->and($cabBooking->fresh()->status)->toBe('confirmed');

    $this->actingAs($admin)->post(route('admin.hotels.store'), [
        'name' => 'Pine Crest Villa',
        'property_type' => 'resort',
        'star_rating' => 5,
        'location' => 'Manali',
        'room_type' => 'Cedar Suite',
        'price_per_night' => 5800,
        'max_guests_per_room' => 3,
        'rating' => 4.9,
        'check_in_time' => '1:00 PM',
        'check_out_time' => '11:00 AM',
        'amenities_text' => 'Heated Floors, Spa',
        'description' => 'Scenic mountain resort.',
        'is_active' => '1',
    ])->assertRedirect(route('admin.hotels.index'));

    $hotel = Hotel::query()->where('name', 'Pine Crest Villa')->firstOrFail();
    $hotelBooking = HotelBooking::factory()->create(['hotel_id' => $hotel->id, 'status' => 'pending']);

    $this->actingAs($admin)->put(route('admin.hotel-bookings.update', $hotelBooking), [
        'status' => 'confirmed',
        'room_allocation' => 'Suite 402',
        'admin_notes' => 'Early check-in approved.',
    ])->assertRedirect(route('admin.hotel-bookings.show', $hotelBooking));

    expect($hotelBooking->fresh()->room_allocation)->toBe('Suite 402');

    // Trash & restore cab
    $this->actingAs($admin)->post(route('admin.cabs.bulk'), [
        'action' => 'trash',
        'ids' => [$cab->id],
    ])->assertRedirect();

    $trashEntry = TrashItem::query()->where('item_type', 'cab')->firstOrFail();
    $this->actingAs($admin)->post(route('admin.trash.restore', $trashEntry))->assertRedirect();
    expect(Cab::query()->where('name', 'Hill Cruiser SUV')->exists())->toBeTrue();
});

test('tour packages show only assigned compatible cabs and hotels and bundle addons cleanly on booking', function () {
    $tour = Tour::factory()->create([
        'title' => 'Spiti Circuit Expedition',
        'price' => 15000,
        'duration_days' => 5,
        'is_active' => true,
    ]);

    $compatibleCab = Cab::factory()->create(['name' => 'Spiti 4x4 Scorpio', 'price_per_day' => 5000, 'seats' => 6, 'is_active' => true]);
    $unrelatedCab = Cab::factory()->create(['name' => 'Shimla City Dzire', 'price_per_day' => 2400, 'seats' => 4, 'is_active' => true]);

    $compatibleHotel = Hotel::factory()->create(['name' => 'Kaza Dome Lodge', 'price_per_night' => 4500, 'max_guests_per_room' => 2, 'is_active' => true]);
    $unrelatedHotel = Hotel::factory()->create(['name' => 'Manali Valley Chalet', 'price_per_night' => 6000, 'max_guests_per_room' => 2, 'is_active' => true]);

    $tour->cabs()->sync([$compatibleCab->id => ['sort_order' => 1]]);
    $tour->hotels()->sync([$compatibleHotel->id => ['sort_order' => 1]]);

    // Show page only renders options attached to this tour package
    $this->get(route('tours.show', $tour))
        ->assertOk()
        ->assertSee('Spiti 4x4 Scorpio')
        ->assertSee('Kaza Dome Lodge')
        ->assertDontSee('Shimla City Dzire')
        ->assertDontSee('Manali Valley Chalet');

    $travelDate = now()->addDays(10)->toDateString();

    // Reject unrelated cab_id or hotel_id
    $this->post(route('tours.book', $tour), [
        'customer_name' => 'Karan Rawat',
        'customer_email' => 'karan@example.com',
        'travel_date' => $travelDate,
        'guests' => 2,
        'cab_id' => $unrelatedCab->id,
    ])->assertSessionHasErrors('cab_id');

    $this->post(route('tours.book', $tour), [
        'customer_name' => 'Karan Rawat',
        'customer_email' => 'karan@example.com',
        'travel_date' => $travelDate,
        'guests' => 2,
        'hotel_id' => $unrelatedHotel->id,
    ])->assertSessionHasErrors('hotel_id');

    // Valid bundled tour + cab + hotel booking
    // Base: 15000 * 2 = 30000
    // Cab addon: 5000 * 5 days = 25000
    // Hotel addon: 4500 * 4 nights (duration_days - 1) * 1 room (2 guests / 2 max) = 18000
    // Expected Total = 73000
    $customer = User::factory()->create(['is_admin' => false]);

    $this->actingAs($customer)->post(route('tours.book', $tour), [
        'customer_name' => $customer->name,
        'customer_email' => $customer->email,
        'customer_phone' => '+91 98100 12345',
        'travel_date' => $travelDate,
        'guests' => 2,
        'cab_id' => $compatibleCab->id,
        'hotel_id' => $compatibleHotel->id,
    ])->assertRedirect(route('tours.show', $tour))
        ->assertSessionHas('booking_success');

    $booking = Booking::query()->firstOrFail();
    expect($booking->cab_id)->toBe($compatibleCab->id)
        ->and($booking->hotel_id)->toBe($compatibleHotel->id)
        ->and((float) $booking->cab_addon_price)->toBe(25000.0)
        ->and((float) $booking->hotel_addon_price)->toBe(18000.0)
        ->and((float) $booking->total_price)->toBe(73000.0);

    $this->actingAs($customer)
        ->get(route('customer.bookings.index'))
        ->assertOk()
        ->assertSee('Spiti 4x4 Scorpio')
        ->assertSee('Kaza Dome Lodge');

    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)
        ->get(route('admin.bookings.show', $booking))
        ->assertOk()
        ->assertSee('Spiti 4x4 Scorpio')
        ->assertSee('Kaza Dome Lodge');

    // Standard booking without add-ons preserves base pricing
    $this->post(route('tours.book', $tour), [
        'customer_name' => 'Base Traveller',
        'customer_email' => 'base@example.com',
        'travel_date' => $travelDate,
        'guests' => 3,
    ])->assertRedirect(route('tours.show', $tour));

    $baseBooking = Booking::query()->where('customer_email', 'base@example.com')->firstOrFail();
    expect($baseBooking->cab_id)->toBeNull()
        ->and($baseBooking->hotel_id)->toBeNull()
        ->and((float) $baseBooking->total_price)->toBe(45000.0);
});

test('multi cab capacity and cross field rules validate properly across tour cab and hotel forms', function () {
    // 1. Tour with 8 guests & 6-seat cab => auto calculates 2 cabs (2 * 4000 * 5 days = 40000)
    $tour = Tour::factory()->create(['price' => 10000, 'duration_days' => 5, 'is_active' => true]);
    $cab = Cab::factory()->create(['seats' => 6, 'price_per_day' => 4000, 'is_active' => true]);
    $hotel = Hotel::factory()->create(['max_guests_per_room' => 3, 'price_per_night' => 3000, 'is_active' => true]);
    $tour->cabs()->sync([$cab->id]);
    $tour->hotels()->sync([$hotel->id]);

    $this->post(route('tours.book', $tour), [
        'customer_name' => 'Group Leader',
        'customer_email' => 'group@example.com',
        'travel_date' => now()->addDays(12)->toDateString(),
        'guests' => 8,
        'cab_id' => $cab->id,
        'hotel_id' => $hotel->id,
    ])->assertRedirect(route('tours.show', $tour));

    $groupBooking = Booking::query()->where('customer_email', 'group@example.com')->firstOrFail();
    expect($groupBooking->cabVehiclesCount())->toBe(2)
        ->and($groupBooking->hotelRoomsCount())->toBe(3)
        ->and((float) $groupBooking->cab_addon_price)->toBe(40000.0)
        ->and((float) $groupBooking->hotel_addon_price)->toBe(36000.0) // 3 rooms * 4 nights * 3000
        ->and((float) $groupBooking->total_price)->toBe(156000.0); // (10000*8) + 40000 + 36000

    // 2. Standalone Cab one_way clears return_date and bills 1 day, and rejects same pickup/dropoff
    $pickup = now()->addDays(6)->toDateString();
    $this->post(route('cabs.book', $cab), [
        'customer_name' => 'Transfer Guest',
        'customer_email' => 'transfer@example.com',
        'customer_phone' => '+91 99999 00001',
        'trip_type' => 'one_way',
        'pickup_location' => 'Shimla',
        'dropoff_location' => 'Shimla',
        'pickup_date' => $pickup,
        'passengers' => 2,
    ])->assertSessionHasErrors('dropoff_location');

    $this->post(route('cabs.book', $cab), [
        'customer_name' => 'Transfer Guest',
        'customer_email' => 'transfer@example.com',
        'customer_phone' => '+91 99999 00001',
        'trip_type' => 'one_way',
        'pickup_location' => 'Chandigarh',
        'dropoff_location' => 'Manali',
        'pickup_date' => $pickup,
        'return_date' => now()->addDays(10)->toDateString(),
        'passengers' => 2,
    ])->assertRedirect();

    $oneWayBooking = CabBooking::query()->where('customer_email', 'transfer@example.com')->firstOrFail();
    expect($oneWayBooking->days_count)->toBe(1)
        ->and($oneWayBooking->return_date)->toBeNull()
        ->and((float) $oneWayBooking->total_price)->toBe(4000.0);

    // 3. Standalone Hotel enforces guests <= rooms * max_guests_per_room and rooms <= guests
    $checkIn = now()->addDays(7)->toDateString();
    $checkOut = now()->addDays(9)->toDateString();

    $this->post(route('hotels.book', $hotel), [
        'customer_name' => 'Overcapacity Guest',
        'customer_email' => 'hotel@example.com',
        'customer_phone' => '+91 99999 00002',
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'rooms_count' => 1,
        'guests_count' => 8,
        'meal_plan' => 'room_only',
    ])->assertSessionHasErrors('rooms_count');

    $this->post(route('hotels.book', $hotel), [
        'customer_name' => 'Empty Rooms Guest',
        'customer_email' => 'hotel@example.com',
        'customer_phone' => '+91 99999 00002',
        'check_in_date' => $checkIn,
        'check_out_date' => $checkOut,
        'rooms_count' => 4,
        'guests_count' => 2,
        'meal_plan' => 'room_only',
    ])->assertSessionHasErrors('rooms_count');
});
