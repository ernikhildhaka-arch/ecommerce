@extends('admin.layouts.app')

@section('title', 'Subcategories Management')

@section('content')

<div class="panel">
    <div class="panel-header">
        <h3>Subcategories</h3>
        <a href="{{ route('admin.subcategories.create') }}" class="btn btn-primary">
            <i class="ti ti-plus"></i> Add Subcategory
        </a>
    </div>

    @if($subCategories->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Subcategory</th>
                    <th>Parent Category</th>
                    <th>Slug</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($subCategories as $subCat)
                    <tr>
                        <td>
                            @if($subCat->image)
                                <img src="{{ asset('storage/' . $subCat->image) }}" class="file-upload-img" style="width: 50px; height: 50px; border-radius: var(--radius-sm);" alt="{{ $subCat->name }}">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background-color: var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                    📁
                                </div>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $subCat->name }}</td>
                        <td>
                            <span style="font-weight: 500; color: var(--color-primary); background-color: var(--color-success-bg); padding: 4px 8px; border-radius: 4px; font-size: 13px;">
                                {{ $subCat->category->name ?? 'None' }}
                            </span>
                        </td>
                        <td><code>{{ $subCat->slug }}</code></td>
                        <td>
                            <span class="badge badge-{{ $subCat->status ? 'success' : 'danger' }}">
                                {{ $subCat->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('admin.subcategories.edit', $subCat->id) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('admin.subcategories.destroy', $subCat->id) }}" method="POST" onsubmit="return confirmDelete(event, 'subcategory')">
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
            {{ $subCategories->links() }}
        </div>
    @else
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No subcategories found. Click 'Add Subcategory' to create one.</p>
    @endif
</div>

@endsection