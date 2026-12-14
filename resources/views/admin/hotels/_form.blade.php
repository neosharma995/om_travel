<div class="form-grid">
    <div class="form-group">
        <label for="name" class="form-label">Property Name *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $hotel->name) }}" class="form-control" required>
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="slug" class="form-label">Slug (optional)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $hotel->slug) }}" class="form-control">
        @error('slug') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="destination_id" class="form-label">Destination</label>
        <select id="destination_id" name="destination_id" class="form-control">
            <option value="">General Himachal</option>
            @foreach ($destinations as $dest)
                <option value="{{ $dest->id }}" @selected((string) old('destination_id', $hotel->destination_id) === (string) $dest->id)>{{ $dest->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="property_type" class="form-label">Property Type *</label>
        <select id="property_type" name="property_type" class="form-control" required>
            @foreach (\App\Models\Hotel::PROPERTY_TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('property_type', $hotel->property_type) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('property_type') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="star_rating" class="form-label">Star Category *</label>
        <select id="star_rating" name="star_rating" class="form-control" required>
            @foreach ([5, 4, 3, 2, 1] as $star)
                <option value="{{ $star }}" @selected((int) old('star_rating', $hotel->star_rating ?? 4) === $star)>{{ $star }} Star</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="location" class="form-label">Address / Area *</label>
        <input type="text" id="location" name="location" value="{{ old('location', $hotel->location) }}" class="form-control" placeholder="e.g. Old Manali Road, Manali" required>
        @error('location') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="room_type" class="form-label">Featured Room Category *</label>
        <input type="text" id="room_type" name="room_type" value="{{ old('room_type', $hotel->room_type ?? 'Deluxe Mountain View Room') }}" class="form-control" required>
        @error('room_type') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price_per_night" class="form-label">Rate Per Night (₹) *</label>
        <input type="number" id="price_per_night" name="price_per_night" value="{{ old('price_per_night', $hotel->price_per_night) }}" step="0.01" min="0" class="form-control" required>
        @error('price_per_night') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="max_guests_per_room" class="form-label">Max Guests / Room *</label>
        <input type="number" id="max_guests_per_room" name="max_guests_per_room" value="{{ old('max_guests_per_room', $hotel->max_guests_per_room ?? 3) }}" min="1" max="20" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="rating" class="form-label">Guest Rating (1.0 - 5.0) *</label>
        <input type="number" id="rating" name="rating" value="{{ old('rating', $hotel->rating ?? 4.8) }}" step="0.1" min="1" max="5" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="check_in_time" class="form-label">Check-In Time *</label>
        <input type="text" id="check_in_time" name="check_in_time" value="{{ old('check_in_time', $hotel->check_in_time ?? '1:00 PM') }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="check_out_time" class="form-label">Check-Out Time *</label>
        <input type="text" id="check_out_time" name="check_out_time" value="{{ old('check_out_time', $hotel->check_out_time ?? '11:00 AM') }}" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="image" class="form-label">Image Path / URL</label>
        <input type="text" id="image" name="image" value="{{ old('image', $hotel->image) }}" class="form-control">
    </div>

    <div class="form-group">
        <label for="image_file" class="form-label">Or Upload Photo</label>
        <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
        @error('image_file') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="sort_order" class="form-label">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $hotel->sort_order ?? 0) }}" min="0" class="form-control">
    </div>

    <div class="form-group" style="display: flex; gap: 18px; align-items: center; padding-top: 24px;">
        <label class="checkbox-label"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $hotel->is_featured))> Featured</label>
        <label class="checkbox-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $hotel->is_active ?? true))> Active</label>
    </div>
</div>

<div class="form-group" style="margin-top: 16px;">
    <label for="summary" class="form-label">Short Summary</label>
    <textarea id="summary" name="summary" rows="2" class="form-control">{{ old('summary', $hotel->summary) }}</textarea>
</div>

<div class="form-group">
    <label for="amenities_text" class="form-label">Amenities (comma or newline separated)</label>
    <textarea id="amenities_text" name="amenities_text" rows="2" class="form-control" placeholder="Heated Floors, Snow Peak Balcony, Wi-Fi, Spa">{{ old('amenities_text', is_array($hotel->amenities) ? implode(', ', $hotel->amenities) : '') }}</textarea>
</div>

<div class="form-group">
    <label for="description" class="form-label">Full Property Description *</label>
    <textarea id="description" name="description" rows="5" class="form-control" required>{{ old('description', $hotel->description) }}</textarea>
    @error('description') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div class="form-grid" style="margin-top: 16px;">
    @include('admin.partials._seo_fields', ['seoModel' => $hotel])
</div>
