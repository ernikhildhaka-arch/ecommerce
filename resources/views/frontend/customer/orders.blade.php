@extends('frontend.layouts.customer')

@section('title', 'My Orders')
@section('page-title', 'My Orders')

@section('content')
<div class="space-y-6">

    {{-- Filter Tabs --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm overflow-x-auto flex space-x-2">
        @php
            $tabs = [
                '' => 'All Orders',
                'pending' => 'Pending',
                'processing' => 'Processing',
                'shipped' => 'Shipped',
                'delivered' => 'Delivered',
                'cancelled' => 'Cancelled'
            ];
        @endphp

        @foreach($tabs as $key => $label)
            <a href="{{ route('customer.orders') }}{{ $key ? '?status=' . $key : '' }}"
               class="px-4 py-2 rounded-xl text-sm font-medium transition whitespace-nowrap
                      {{ ($status === $key || ($status === null && $key === '')) ? 'bg-organicGreen text-white' : 'text-gray-500 hover:bg-gray-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    {{-- Orders Panel --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
        @if($orders->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="text-gray-400 border-b border-gray-100">
                            <th class="pb-3 font-semibold">Order ID</th>
                            <th class="pb-3 font-semibold hidden md:table-cell">Items</th>
                            <th class="pb-3 font-semibold">Date</th>
                            <th class="pb-3 font-semibold">Total</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-gray-600">
                        @foreach($orders as $order)
                            <tr>
                                <td class="py-4 font-semibold text-gray-800">#AO-{{ $order->id }}</td>
                                <td class="py-4 text-xs text-gray-500 max-w-[240px] truncate hidden md:table-cell">
                                    {{ $order->items->pluck('product.name')->implode(', ') ?: 'Product Items' }}
                                </td>
                                <td class="py-4 text-xs">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="py-4 font-bold text-gray-800">
                                    ₹{{ number_format($order->total_amount, 2) }}
                                </td>
                                <td class="py-4">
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
                                <td class="py-4 text-right">
                                    <a href="{{ route('customer.orders.show', $order->id) }}"
                                       class="bg-organicGreen text-white text-xs px-3.5 py-2 rounded-xl font-medium hover:bg-opacity-90 transition">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <i class="fa-solid fa-box-open text-4xl mb-4 block opacity-30"></i>
                <p class="text-gray-500 font-medium">No orders found for this filter.</p>
                <a href="{{ route('home') }}" class="text-organicGreen hover:underline text-sm font-semibold mt-2 inline-block">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
