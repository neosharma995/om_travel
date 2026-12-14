<div class="form-grid">
    <div class="form-group">
        <label for="name" class="form-label">Vehicle Name *</label>
        <input type="text" id="name" name="name" value="{{ old('name', $cab->name) }}" class="form-control" required>
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="slug" class="form-label">Slug (optional)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $cab->slug) }}" class="form-control">
        @error('slug') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="category" class="form-label">Vehicle Category *</label>
        <select id="category" name="category" class="form-control" required>
            @foreach (\App\Models\Cab::CATEGORIES as $key => $label)
                <option value="{{ $key }}" @selected(old('category', $cab->category) === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('category') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="base_location" class="form-label">Base Hub / Location *</label>
        <input type="text" id="base_location" name="base_location" value="{{ old('base_location', $cab->base_location) }}" class="form-control" placeholder="e.g. Shimla / Chandigarh" required>
        @error('base_location') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="transmission" class="form-label">Transmission *</label>
        <select id="transmission" name="transmission" class="form-control" required>
            @foreach (\App\Models\Cab::TRANSMISSIONS as $key => $label)
                <option value="{{ $key }}" @selected(old('transmission', $cab->transmission) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="fuel_type" class="form-label">Fuel Type *</label>
        <select id="fuel_type" name="fuel_type" class="form-control" required>
            @foreach (\App\Models\Cab::FUEL_TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('fuel_type', $cab->fuel_type) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="seats" class="form-label">Passenger Seats *</label>
        <input type="number" id="seats" name="seats" value="{{ old('seats', $cab->seats ?? 6) }}" min="1" max="45" class="form-control" required>
        @error('seats') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="luggage_capacity" class="form-label">Luggage Bags Capacity *</label>
        <input type="number" id="luggage_capacity" name="luggage_capacity" value="{{ old('luggage_capacity', $cab->luggage_capacity ?? 4) }}" min="0" max="45" class="form-control" required>
        @error('luggage_capacity') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price_per_day" class="form-label">Tariff Per Day (₹) *</label>
        <input type="number" id="price_per_day" name="price_per_day" value="{{ old('price_per_day', $cab->price_per_day) }}" step="0.01" min="0" class="form-control" required>
        @error('price_per_day') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price_per_km" class="form-label">Extra Per Km Rate (₹)</label>
        <input type="number" id="price_per_km" name="price_per_km" value="{{ old('price_per_km', $cab->price_per_km) }}" step="0.01" min="0" class="form-control">
    </div>

    <div class="form-group">
        <label for="image" class="form-label">Image Path / URL</label>
        <input type="text" id="image" name="image" value="{{ old('image', $cab->image) }}" class="form-control">
    </div>

    <div class="form-group">
        <label for="image_file" class="form-label">Or Upload Photo</label>
        <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control">
        @error('image_file') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="sort_order" class="form-label">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $cab->sort_order ?? 0) }}" min="0" class="form-control">
    </div>

    <div class="form-group" style="display: flex; gap: 18px; align-items: center; padding-top: 24px; flex-wrap: wrap;">
        <label class="checkbox-label"><input type="checkbox" name="has_ac" value="1" @checked(old('has_ac', $cab->has_ac ?? true))> Climate AC</label>
        <label class="checkbox-label"><input type="checkbox" name="driver_included" value="1" @checked(old('driver_included', $cab->driver_included ?? true))> Chauffeur Included</label>
        <label class="checkbox-label"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $cab->is_featured))> Featured</label>
        <label class="checkbox-label"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $cab->is_active ?? true))> Active</label>
    </div>
</div>

<div class="form-group" style="margin-top: 16px;">
    <label for="features_text" class="form-label">Features (comma or newline separated)</label>
    <textarea id="features_text" name="features_text" rows="2" class="form-control" placeholder="Captain Seats, Roof Carrier, Snow Chains Ready">{{ old('features_text', is_array($cab->features) ? implode(', ', $cab->features) : '') }}</textarea>
</div>

<div class="form-group">
    <label for="description" class="form-label">Vehicle Description</label>
    <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $cab->description) }}</textarea>
</div>

<div class="form-grid" style="margin-top: 16px;">
    @include('admin.partials._seo_fields', ['seoModel' => $cab])
</div>
