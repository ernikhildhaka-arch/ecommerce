@extends('admin.layouts.app')

@section('title', 'Brands Management')

@section('content')

<div class="panel">
    <div class="panel-header">
        <h3>Brands</h3>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">
            <i class="ti ti-plus"></i> Add Brand
        </a>
    </div>

    @if($brands->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Logo</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($brands as $brand)
                    <tr>
                        <td>
                            @if($brand->image)
                                <img src="{{ asset('storage/' . $brand->image) }}" class="file-upload-img" style="width: 50px; height: 50px; border-radius: var(--radius-sm);" alt="{{ $brand->name }}">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background-color: var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                    🏷️
                                </div>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $brand->name }}</td>
                        <td><code>{{ $brand->slug }}</code></td>
                        <td>
                            <span class="badge badge-{{ $brand->status ? 'success' : 'danger' }}">
                                {{ $brand->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" onsubmit="return confirmDelete(event, 'brand')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrapper">
            {{ $brands->links() }}
        </div>
    @else
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No brands found. Click 'Add Brand' to create one.</p>
    @endif
</div>

@endsection
