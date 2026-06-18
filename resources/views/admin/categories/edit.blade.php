@extends('admin.layouts.app')

@section('title', 'Edit Category')

@section('content')

<div class="panel" style="max-width: 600px; margin: 0 auto;">
    <div class="panel-header">
        <h3>Edit Category: {{ $category->name }}</h3>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary btn-sm">
            <i class="ti ti-arrow-left"></i> Back
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Category Name *</label>
            <input type="text" name="name" id="name" class="form-control" placeholder="e.g. Green Tea" required value="{{ old('name', $category->name) }}">
            @error('name')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" placeholder="Brief description about this category...">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="image">Category Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            @if($category->image)
                <div class="file-upload-preview">
                    <img src="{{ asset('storage/' . $category->image) }}" class="file-upload-img" alt="Current Image">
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
                    <input type="checkbox" name="status" value="1" {{ $category->status ? 'checked' : '' }}>
                    <span class="slider"></span>
                </label>
                <span style="font-size: 14px; font-weight: 500;">Active Status</span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy"></i> Update Category
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

@endsection
