@extends('admin.layouts.app')

@section('title', 'Edit Subcategory')

@section('content')

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-header">
        <h3>Edit Subcategory: {{ $subCategory->name }}</h3>
        <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.subcategories.update', $subCategory->id) }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="category_id">Parent Category *</label>
            <select name="category_id" id="category_id" required>
                <option value="">Select Parent Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $subCategory->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="name">Subcategory Name *</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Organic Loose Leaf" required value="{{ old('name', $subCategory->name) }}">
            @error('name')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" placeholder="Brief description about this subcategory...">{{ old('description', $subCategory->description) }}</textarea>
            @error('description')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Subcategory Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @if($subCategory->image)
                <div class="file-upload-preview">
                    <img src="{{ asset('storage/' . $subCategory->image) }}" class="file-upload-img" alt="Current Image">
                    <span style="font-size: 13px; color: var(--text-muted);">Current image. Upload a new one to replace it.</span>
                </div>
            @endif
            @error('image')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <div class="switch-group">
                <label class="switch">
                    <input type="checkbox" name="status" value="1" {{ $subCategory->status ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
                <span style="font-size: 14px; font-weight: 500;">Active Status</span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Update Subcategory
            </button>
            <a href="{{ route('admin.subcategories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection
