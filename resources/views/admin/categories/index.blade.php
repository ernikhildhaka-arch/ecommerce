@extends('admin.layouts.app')

@section('title', 'Categories Management')

@section('content')

<div class="panel">
    <div class="panel-header">
        <h3>Categories</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
            <i class="ti ti-plus"></i> Add Category
        </a>
    </div>

    @if($categories->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" class="file-upload-img" style="width: 50px; height: 50px; border-radius: var(--radius-sm);" alt="{{ $category->name }}">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background-color: var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                    📁
                                </div>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $category->name }}</td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td>
                            <span class="badge badge-{{ $category->status ? 'success' : 'danger' }}">
                                {{ $category->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirmDelete(event, 'category')">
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
            {{ $categories->links() }}
        </div>
    @else
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No categories found. Click 'Add Category' to create one.</p>
    @endif
</div>

@endsection
