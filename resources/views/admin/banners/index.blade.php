@extends('admin.layouts.app')

@section('title', 'Banners Management')

@section('content')

<div class="grid-2">

    {{-- Banner List --}}
    <div class="panel">
        <h3>Active Banners</h3>

        @if($banners->count() > 0)
            <table style="margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Banner Info</th>
                        <th>Link</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($banners as $banner)
                        <tr>
                            <td>
                                @if($banner->image)
                                    <img src="{{ asset('storage/' . $banner->image) }}" class="file-upload-img" style="width: 80px; height: 50px; border-radius: var(--radius-sm);" alt="{{ $banner->title }}">
                                @else
                                    <div style="width: 80px; height: 50px; border-radius: var(--radius-sm); background-color: var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                        🖼️
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong style="color: var(--color-primary); font-size: 15px;">{{ $banner->title }}</strong>
                                <div style="font-size: 12px; color: var(--text-muted);">{{ $banner->subtitle }}</div>
                            </td>
                            <td><code>{{ $banner->link ?? 'N/A' }}</code></td>
                            <td>
                                <span class="badge badge-{{ $banner->status ? 'success' : 'danger' }}">
                                    {{ $banner->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <form action="{{ route('admin.banners.destroy', $banner->id) }}" method="POST" onsubmit="return confirmDelete(event, 'banner')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No banners found in database.</p>
        @endif
    </div>

    {{-- Add Banner Form --}}
    <div class="panel">
        <h3>Create Banner</h3>

        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" style="margin-top: 20px;">
            @csrf

            <div class="form-group">
                <label for="title">Banner Title *</label>
                <input type="text" name="title" id="title" class="form-control" placeholder="e.g. Abhinandan Chai Festival" required>
                @error('title')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="subtitle">Subtitle / Promotion Text</label>
                <input type="text" name="subtitle" id="subtitle" class="form-control" placeholder="e.g. Up to 15% OFF on select blends">
                @error('subtitle')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Banner Image *</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*" required>
                @error('image')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="link">Redirect Link (URL Path)</label>
                <input type="text" name="link" id="link" class="form-control" placeholder="e.g. /category/tea">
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

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                <i class="ti ti-device-floppy"></i> Save Banner
            </button>
        </form>
    </div>

</div>

@endsection