@extends('admin.layouts.app')

@section('title', 'Add Brand')

@section('content')

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-header">
        <h3>Create Brand</h3>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        @csrf

        <div class="form-group">
            <label for="name">Brand Name *</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Organic India" required value="{{ old('name') }}">
            @error('name')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" placeholder="Brief description about this brand...">{{ old('description') }}</textarea>
            @error('description')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Brand Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @error('image')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <div class="switch-group">
                <label class="switch">
                    <input type="checkbox" name="status" checked value="1">
                    <span class="slider"></span>
                </label>
                <span style="font-size: 14px; font-weight: 500;">Active Status</span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Save Brand
            </button>
            <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection
