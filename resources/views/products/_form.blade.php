@php
    $editing = isset($product);
@endphp

<div class="form-grid">

    <div class="form-group full-width">
        <label for="name">Product Name</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $product->name ?? '') }}"
               required>
        @error('name') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="sku">SKU</label>
        <input type="text" id="sku" name="sku"
               value="{{ old('sku', $product->sku ?? '') }}"
               required>
        @error('sku') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="category">Category</label>
        <select name="category" id="category" required>
            @foreach(['Video Game', 'Console', 'Accessory', 'Collectible'] as $category)
                <option value="{{ $category }}"
                    @selected(old('category', $product->category ?? '') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="platform">Platform</label>
        <input type="text" id="platform" name="platform"
               value="{{ old('platform', $product->platform ?? '') }}"
               placeholder="e.g. PlayStation 5">
        @error('platform') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="condition">Condition</label>
        <select name="condition" id="condition" required>
            @foreach(['New', 'Like New', 'Good', 'Acceptable'] as $condition)
                <option value="{{ $condition }}"
                    @selected(old('condition', $product->condition ?? 'New') === $condition)>
                    {{ $condition }}
                </option>
            @endforeach
        </select>
        @error('condition') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="price">Price ($)</label>
        <input type="number" id="price" name="price" step="0.01" min="0"
               value="{{ old('price', $product->price ?? '') }}" required>
        @error('price') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" min="0"
               value="{{ old('quantity', $product->quantity ?? 0) }}" required>
        @error('quantity') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="minimum_stock">Minimum Stock Alert</label>
        <input type="number" id="minimum_stock" name="minimum_stock" min="0"
               value="{{ old('minimum_stock', $product->minimum_stock ?? 5) }}" required>
        @error('minimum_stock') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group full-width checkbox-group">
        <input type="hidden" name="is_preowned" value="0">
        <input type="checkbox" id="is_preowned" name="is_preowned" value="1"
               @checked(old('is_preowned', $product->is_preowned ?? false))>
        <label for="is_preowned">Pre-owned product</label>
    </div>

</div>

<div class="form-actions">
    <a href="{{ route('products.index') }}" class="btn btn-secondary">
        Cancel
    </a>
    <button type="submit" class="btn btn-primary">
        {{ $editing ? 'Save Changes' : 'Add Product' }}
    </button>
</div>
