@extends('admin.layouts.app')

@section('title', 'Edit Brand')

@section('content')

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-header">
        <h3>Edit Brand: {{ $brand->name }}</h3>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Brand Name *</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Organic India" required value="{{ old('name', $brand->name) }}">
            @error('name')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" placeholder="Brief description about this brand...">{{ old('description', $brand->description) }}</textarea>
            @error('description')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Brand Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @if($brand->image)
                <div class="file-upload-preview">
                    <img src="{{ asset('storage/' . $brand->image) }}" class="file-upload-img" alt="Current Image">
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
                    <input type="checkbox" name="status" value="1" {{ $brand->status ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
                <span style="font-size: 14px; font-weight: 500;">Active Status</span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Update Brand
            </button>
            <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection
