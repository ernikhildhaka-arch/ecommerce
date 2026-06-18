@extends('admin.layouts.app')

@section('title', 'Products Management')

@section('content')

<div class="panel">
    <div class="panel-header">
        <h3>Products</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="ti ti-plus"></i> Add Product
        </a>
    </div>

    @if($products->count() > 0)
        <table style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Product Info</th>
                    <th>Category</th>
                    <th>SKU</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Featured</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                    <tr>
                        <td>
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}" class="file-upload-img" style="width: 50px; height: 50px; border-radius: var(--radius-sm);" alt="{{ $product->name }}">
                            @else
                                <div style="width: 50px; height: 50px; border-radius: var(--radius-sm); background-color: var(--border-color); display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                    📦
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 15px;">{{ $product->name }}</div>
                            @if($product->brand)
                                <span style="font-size: 11px; color: var(--text-muted); font-weight: 500;">Brand: {{ $product->brand->name }}</span>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 500; font-size: 13px; color: var(--color-primary);">
                                {{ $product->category->name ?? 'None' }}
                            </div>
                            @if($product->subCategory)
                                <div style="font-size: 11px; color: var(--text-muted);">↳ {{ $product->subCategory->name }}</div>
                            @endif
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>
                            @if($product->sale_price)
                                <div style="font-weight: 600; color: var(--color-primary);">₹{{ number_format($product->sale_price, 2) }}</div>
                                <div style="font-size: 11px; text-decoration: line-through; color: var(--text-muted);">₹{{ number_format($product->price, 2) }}</div>
                            @else
                                <div style="font-weight: 600;">₹{{ number_format($product->price, 2) }}</div>
                            @endif
                        </td>
                        <td>
                            <span style="font-weight: 600; color: {{ $product->stock < 5 ? 'var(--color-danger)' : 'inherit' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $product->status ? 'success' : 'danger' }}">
                                {{ $product->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $product->is_featured ? 'info' : 'secondary' }}" style="background-color: {{ !$product->is_featured ? 'var(--border-color)' : '' }}">
                                {{ $product->is_featured ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: inline-flex; gap: 8px;">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-secondary btn-sm" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirmDelete(event, 'product')">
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
            {{ $products->links() }}
        </div>
    @else
        <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No products found. Click 'Add Product' to create one.</p>
    @endif
</div>

@endsection