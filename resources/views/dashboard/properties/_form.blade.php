@php
    /** @var \App\Data\PropertyData|null $data */
    $val = fn (string $field, $default = null) => old($field, $data?->{$field} ?? $default);
    $typeVal = old('type', $data?->type?->value);
    $statusVal = old('status', $data?->status?->value);
    $featuredVal = (bool) old('is_featured', $data?->is_featured ?? false);
@endphp

<form action="{{ $action }}" method="POST" class="panel">
    @csrf
    @if (($method ?? 'POST') === 'PUT')
        @method('PUT')
    @endif

    @if ($errors->any())
        <div class="alert alert--error">Please fix the errors below and try again.</div>
    @endif

    <div class="form-row">
        <div>
            <label class="field-label" for="title">Title</label>
            <input class="input" type="text" id="title" name="title" value="{{ $val('title') }}" required>
            @error('title')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row form-grid-3">
        <div>
            <label class="field-label" for="type">Type</label>
            <select class="select" id="type" name="type" required>
                @foreach (\App\Enums\PropertyType::options() as $value => $label)
                    <option value="{{ $value }}" @selected($typeVal === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="field-label" for="status">Status</label>
            <select class="select" id="status" name="status" required>
                @foreach (\App\Enums\ListingStatus::options() as $value => $label)
                    <option value="{{ $value }}" @selected($statusVal === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="field-label" for="price">Price ($)</label>
            <input class="input" type="number" step="0.01" min="0" id="price" name="price" value="{{ $val('price') }}" required>
            @error('price')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row form-grid-3">
        <div>
            <label class="field-label" for="bedrooms">Bedrooms</label>
            <input class="input" type="number" min="0" id="bedrooms" name="bedrooms" value="{{ $val('bedrooms', 0) }}" required>
            @error('bedrooms')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="field-label" for="bathrooms">Bathrooms</label>
            <input class="input" type="number" min="0" id="bathrooms" name="bathrooms" value="{{ $val('bathrooms', 0) }}" required>
            @error('bathrooms')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="field-label" for="area">Area (sqft)</label>
            <input class="input" type="number" min="0" id="area" name="area" value="{{ $val('area') }}" required>
            @error('area')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row">
        <div>
            <label class="field-label" for="address">Address</label>
            <input class="input" type="text" id="address" name="address" value="{{ $val('address') }}" required>
            @error('address')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row form-grid-3">
        <div>
            <label class="field-label" for="city">City</label>
            <input class="input" type="text" id="city" name="city" value="{{ $val('city') }}" required>
            @error('city')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="field-label" for="state">State</label>
            <input class="input" type="text" id="state" name="state" value="{{ $val('state') }}" required>
            @error('state')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="field-label" for="year_built">Year built</label>
            <input class="input" type="number" min="1800" max="2100" id="year_built" name="year_built" value="{{ $val('year_built') }}">
            @error('year_built')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row">
        <div>
            <label class="field-label" for="image_url">Image URL</label>
            <input class="input" type="url" id="image_url" name="image_url" value="{{ $val('image_url') }}" placeholder="https://…" required>
            @error('image_url')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row">
        <div>
            <label class="field-label" for="description">Description</label>
            <textarea class="textarea" id="description" name="description" required>{{ $val('description') }}</textarea>
            @error('description')<div class="field-error">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-row">
        <label class="checkbox">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" value="1" @checked($featuredVal)>
            Feature this property on the homepage
        </label>
    </div>

    <div style="display:flex;gap:.75rem;margin-top:.5rem">
        <button type="submit" class="btn btn--primary">{{ $submitLabel ?? 'Save property' }}</button>
        <a href="{{ route('dashboard.index') }}" class="btn btn--ghost">Cancel</a>
    </div>
</form>
