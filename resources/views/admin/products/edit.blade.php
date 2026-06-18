@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')

<div class="panel" style="max-width: 850px; margin: 0 auto;">
    <div class="panel-header">
        <h3>Edit Product: {{ $product->name }}</h3>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="name">Product Name *</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Premium Darjeeling Green Tea" required value="{{ old('name', $product->name) }}">
                @error('name')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="sku">SKU Code *</label>
                <input type="text" name="sku" id="sku" class="form-control" placeholder="e.g. TEA-DARJ-001" required value="{{ old('sku', $product->sku) }}">
                @error('sku')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category *</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="sub_category_id">Subcategory</label>
                <select name="sub_category_id" id="sub_category_id">
                    <option value="">Select Subcategory (Optional)</option>
                    @foreach($allSubcategories as $subcat)
                        <option value="{{ $subcat->id }}" data-category="{{ $subcat->category_id }}" {{ old('sub_category_id', $product->sub_category_id) == $subcat->id ? 'selected' : '' }}>
                            {{ $subcat->name }}
                        </option>
                    @endforeach
                </select>
                @error('sub_category_id')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="brand_id">Brand</label>
                <select name="brand_id" id="brand_id">
                    <option value="">Select Brand (Optional)</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
                @error('brand_id')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="weight">Weight (grams / kg)</label>
                <input type="number" step="0.01" name="weight" id="weight" class="form-control" placeholder="e.g. 250" value="{{ old('weight', $product->weight) }}">
                @error('weight')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tea_type_id">Tea Type (Classification)</label>
                <select name="tea_type_id" id="tea_type_id">
                    <option value="">Select Tea Type (Optional)</option>
                    @foreach($teaTypes as $type)
                        <option value="{{ $type->id }}" {{ old('tea_type_id', $product->tea_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('tea_type_id')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="spice_type_id">Spice Type (Classification)</label>
                <select name="spice_type_id" id="spice_type_id">
                    <option value="">Select Spice Type (Optional)</option>
                    @foreach($spiceTypes as $type)
                        <option value="{{ $type->id }}" {{ old('spice_type_id', $product->spice_type_id) == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('spice_type_id')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Regular Price (₹) *</label>
                <input type="number" step="0.01" name="price" id="price" class="form-control" placeholder="e.g. 499.00" required value="{{ old('price', $product->price) }}">
                @error('price')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="sale_price">Sale Price (₹)</label>
                <input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control" placeholder="e.g. 399.00" value="{{ old('sale_price', $product->sale_price) }}">
                @error('sale_price')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="stock">Available Stock *</label>
                <input type="number" name="stock" id="stock" class="form-control" placeholder="e.g. 50" required value="{{ old('stock', $product->stock) }}">
                @error('stock')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="main_image">Main Image</label>
                <input type="file" name="main_image" id="main_image" class="form-control" accept="image/*">
                @if($product->main_image)
                    <div class="file-upload-preview">
                        <img src="{{ asset('storage/' . $product->main_image) }}" class="file-upload-img" alt="Current Image">
                        <span style="font-size: 13px; color: var(--text-muted);">Current product image. Upload a new one to replace it.</span>
                    </div>
                @endif
                @error('main_image')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="short_description">Short Description</label>
            <textarea name="short_description" id="short_description" rows="2" placeholder="Brief summary of the product (visible on cards)...">{{ old('short_description', $product->short_description) }}</textarea>
            @error('short_description')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Detailed Description</label>
            <textarea name="description" id="description" rows="5" placeholder="Full product details, brewing instructions, ingredients, etc...">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-row" style="margin-top: 15px;">
            <div class="form-group">
                <div class="switch-group">
                    <label class="switch">
                        <input type="checkbox" name="status" value="1" {{ $product->status ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span style="font-size: 14px; font-weight: 500;">Active Status</span>
                </div>
            </div>

            <div class="form-group">
                <div class="switch-group">
                    <label class="switch">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span style="font-size: 14px; font-weight: 500;">Featured Product</span>
                </div>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Update Product
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('sub_category_id');
    const subcategoryOptions = Array.from(subcategorySelect.options);

    function filterSubcategories(init = false) {
        const selectedCategoryId = categorySelect.value;
        const currentSubcategoryId = subcategorySelect.value;

        // Remove options
        subcategorySelect.innerHTML = '<option value="">Select Subcategory (Optional)</option>';

        // Append only matching options
        subcategoryOptions.forEach(option => {
            if (option.value === "" || option.getAttribute('data-category') === selectedCategoryId) {
                subcategorySelect.appendChild(option);
            }
        });

        if (init) {
            subcategorySelect.value = currentSubcategoryId;
        } else {
            subcategorySelect.value = "";
        }
    }

    categorySelect.addEventListener('change', () => filterSubcategories(false));
    
    // Filter on initial load to display selected values correctly
    if (categorySelect.value) {
        filterSubcategories(true);
    }
});
</script>
@endpush

@endsection
