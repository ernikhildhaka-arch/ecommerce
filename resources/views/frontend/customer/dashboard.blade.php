{{--
    File: resources/views/frontend/customer/dashboard.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@index
    Route: GET /dashboard  →  customer.dashboard
--}}

@extends('frontend.layouts.customer')

@section('title', 'Dashboard')

@section('page-title', 'Welcome, ' . auth()->user()->name . '!')

@section('content')
<div class="space-y-6">

    {{-- ── STAT CARDS ────────────────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

        {{-- Active Orders --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Active Orders</p>
                <h3 class="text-3xl font-bold mt-1 text-gray-800">{{ $activeOrdersCount ?? 0 }}</h3>
            </div>
            <a href="{{ route('customer.orders') }}"
               class="bg-organicGreen text-white text-xs px-4 py-2 rounded-xl hover:bg-opacity-90 font-medium whitespace-nowrap">
                Track Status
            </a>
        </div>

        {{-- Total Spent --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Spent</p>
                <h3 class="text-3xl font-bold mt-1 text-gray-800">
                    ₹{{ number_format($totalSpent ?? 0, 2) }}
                </h3>
            </div>
            <i class="fa-solid fa-wallet text-2xl text-organicGold opacity-60"></i>
        </div>

        {{-- Wishlist --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Wishlist</p>
                <h3 class="text-3xl font-bold mt-1 text-gray-800">{{ $wishlistCount ?? 0 }}</h3>
            </div>
            <a href="{{ route('customer.wishlist') }}"
               class="text-organicGreen border border-organicGreen text-xs px-4 py-2 rounded-xl hover:bg-organicGreen hover:text-white transition font-medium">
                View
            </a>
        </div>

        {{-- Completed Orders --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Completed Orders</p>
                <h3 class="text-3xl font-bold mt-1 text-gray-800">{{ $completedOrdersCount ?? 0 }}</h3>
            </div>
            <i class="fa-solid fa-circle-check text-2xl text-green-400 opacity-70"></i>
        </div>

    </div>

    {{-- ── RECOMMENDED PRODUCTS ───────────────────────────────────────────── --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h4 class="text-lg font-bold text-gray-800">Recommended For You</h4>
                <p class="text-xs text-gray-400 mt-0.5">Based on your frequent purchases and local favourites</p>
            </div>
            <a href="{{ route('home') }}" class="text-xs font-semibold text-organicGreen hover:underline">
                View All Products
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($recommendedProducts ?? [] as $product)
                <div class="border border-gray-100 p-4 rounded-xl flex items-center justify-between hover:border-organicGreen transition">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-organicGold text-xl flex-shrink-0 overflow-hidden">
                            @if($product->main_image)
                                <img src="{{ asset('storage/' . $product->main_image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover rounded-lg">
                            @else
                                <i class="fa-solid fa-leaf"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-gray-800 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-400">₹{{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('cart.add') }}" class="flex-shrink-0 ml-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit"
                                class="bg-organicGreen text-white text-xs px-2.5 py-1.5 rounded-lg font-medium hover:bg-opacity-90">
                            <i class="fa-solid fa-plus mr-1"></i> Order
                        </button>
                    </form>
                </div>
            @empty
                {{-- Shown only if controller sends empty collection --}}
                <div class="col-span-3 text-center py-8 text-gray-400 text-sm">
                    <i class="fa-solid fa-leaf text-3xl mb-3 block opacity-30"></i>
                    No recommendations yet. Start exploring our products!
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── RECENT ORDERS TABLE ─────────────────────────────────────────────── --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-gray-800">Recent Orders</h4>
            <a href="{{ route('customer.orders') }}"
               class="text-xs font-semibold text-organicGreen hover:underline">
                View All
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-gray-400 border-b border-gray-100">
                        <th class="pb-3 font-semibold">Order ID</th>
                        <th class="pb-3 font-semibold hidden md:table-cell">Items</th>
                        <th class="pb-3 font-semibold">Date</th>
                        <th class="pb-3 font-semibold">Amount</th>
                        <th class="pb-3 font-semibold">Status</th>
                        <th class="pb-3 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-gray-600">
                    @forelse($recentOrders ?? [] as $order)
                        <tr>
                            <td class="py-3.5 font-medium text-gray-800">#AO-{{ $order->id }}</td>
                            <td class="py-3.5 text-xs text-gray-500 max-w-[200px] truncate hidden md:table-cell">
                                {{ $order->items->pluck('product.name')->implode(', ') }}
                            </td>
                            <td class="py-3.5 text-xs">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="py-3.5 font-semibold text-gray-800">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>
                            <td class="py-3.5">
                                @php
                                    $badge = match($order->status) {
                                        'pending'    => 'bg-yellow-50 text-yellow-600',
                                        'processing' => 'bg-blue-50 text-blue-600',
                                        'shipped'    => 'bg-purple-50 text-purple-600',
                                        'delivered'  => 'bg-green-50 text-green-600',
                                        'cancelled'  => 'bg-red-50 text-red-600',
                                        default      => 'bg-gray-50 text-gray-600',
                                    };
                                @endphp
                                <span class="text-xs px-2.5 py-1 rounded-full font-medium {{ $badge }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 text-right">
                                <a href="{{ route('customer.orders.show', $order->id) }}"
                                   class="text-organicGreen hover:underline font-medium text-xs">
                                    View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-gray-400 text-sm">
                                <i class="fa-solid fa-box-open text-3xl mb-3 block opacity-30"></i>
                                No orders yet. <a href="{{ route('home') }}" class="text-organicGreen hover:underline font-medium">Start shopping!</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection