{{--
    File: resources/views/frontend/customer/order-details.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@orderShow($id)
    Route: GET /orders/{id}  →  customer.orders.show
--}}

@extends('frontend.layouts.customer')

@section('title', 'Order Details #' . $order->order_number)

@section('page-title')
<div class="flex items-center space-x-3 text-sm md:text-base">
    <a href="{{ route('customer.orders') }}" class="text-gray-500 hover:text-organicGreen font-medium">
        <i class="fa-solid fa-arrow-left"></i> Back to Orders
    </a>
    <span class="text-gray-300">/</span>
    <span class="text-gray-800 font-semibold">Order Details</span>
</div>
@endsection

@section('content')
<div class="space-y-8" id="print-area">
    
    {{-- ── TOP METADATA & ACTIONS CARD ────────────────────────────────────── --}}
    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center space-x-3">
                <h3 class="text-xl font-bold text-gray-800">Order #{{ $order->order_number }}</h3>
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
                <span class="text-xs px-3 py-1 rounded-full font-medium {{ $badge }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <p class="text-xs text-gray-400 mt-1">
                Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}
            </p>
        </div>
        
        <div class="flex flex-wrap gap-2 w-full md:w-auto">
            <button onclick="window.print()" class="flex-1 md:flex-initial text-center bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 text-xs px-4 py-2.5 rounded-xl font-semibold transition flex items-center justify-center space-x-2">
                <i class="fa-solid fa-print"></i>
                <span>Print Invoice</span>
            </button>
            
            @if(in_array($order->status, ['pending', 'processing']))
                <form action="#" method="POST" onsubmit="alert('Cancellation request submitted successfully! We are processing your request.'); return false;" class="flex-1 md:flex-initial">
                    @csrf
                    <button type="submit" class="w-full text-center bg-red-50 border border-red-200 text-red-600 hover:bg-red-100 text-xs px-4 py-2.5 rounded-xl font-semibold transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Cancel Order</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- ── VISUAL PROGRESS STEPPER ────────────────────────────────────────── --}}
    <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm">
        <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-6">Delivery Progress</h4>
        
        @php
            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
            $currentStatusIndex = array_search($order->status, $statuses);
            
            if ($order->status === 'cancelled') {
                $currentStatusIndex = -1;
            }
        @endphp

        @if($order->status === 'cancelled')
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-center space-x-3 text-red-800 text-sm">
                <i class="fa-solid fa-circle-xmark text-xl"></i>
                <div>
                    <span class="font-bold">This order was cancelled.</span> If you believe this was in error, please support ticket.
                </div>
            </div>
        @else
            <div class="relative flex flex-col md:flex-row justify-between items-center md:items-start gap-8 md:gap-0">
                {{-- Connector Line --}}
                <div class="absolute top-5 left-[12%] right-[12%] h-0.5 bg-gray-100 hidden md:block z-0">
                    <div class="h-full bg-organicGreen transition-all duration-500" 
                         style="width: {{ $currentStatusIndex >= 0 ? ($currentStatusIndex / 3) * 100 : 0 }}%">
                    </div>
                </div>

                {{-- Steps --}}
                @foreach([
                    ['name' => 'Placed', 'icon' => 'fa-clipboard-list', 'desc' => 'Order received'],
                    ['name' => 'Processing', 'icon' => 'fa-rotate', 'desc' => 'Preparing items'],
                    ['name' => 'Shipped', 'icon' => 'fa-truck-fast', 'desc' => 'In transit'],
                    ['name' => 'Delivered', 'icon' => 'fa-circle-check', 'desc' => 'Delivered to you']
                ] as $index => $step)
                    @php
                        $isCompleted = $currentStatusIndex >= $index;
                        $isActive = $currentStatusIndex === $index;
                    @endphp
                    <div class="flex flex-row md:flex-col items-center text-left md:text-center z-10 w-full md:w-1/4 space-x-4 md:space-x-0">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center transition duration-300 md:mb-3 flex-shrink-0
                            {{ $isCompleted ? 'bg-organicGreen text-white' : 'bg-gray-100 text-gray-400' }}
                            {{ $isActive ? 'ring-4 ring-green-100 border-2 border-organicGreen font-bold' : '' }}">
                            <i class="fa-solid {{ $step['icon'] }} text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold {{ $isCompleted ? 'text-gray-800' : 'text-gray-400' }}">{{ $step['name'] }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── ITEMS TABLE ────────────────────────────────────────────────────── --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Ordered Items</h4>
            <span class="text-xs font-semibold text-gray-400">
                {{ $order->items->sum('quantity') }} items
            </span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="text-gray-400 border-b border-gray-100 bg-gray-50">
                        <th class="py-3 px-6 font-semibold">Product</th>
                        <th class="py-3 px-6 font-semibold">Price</th>
                        <th class="py-3 px-6 font-semibold text-center">Quantity</th>
                        <th class="py-3 px-6 font-semibold text-right">Total</th>
                        @if($order->status === 'delivered')
                            <th class="py-3 px-6 font-semibold text-right">Feedback</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-gray-600">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center text-organicGold text-xl flex-shrink-0 overflow-hidden">
                                        @if($item->product && $item->product->main_image)
                                            <img src="{{ asset('storage/' . $item->product->main_image) }}" 
                                                 alt="{{ $item->product_name }}" 
                                                 class="w-full h-full object-cover">
                                        @else
                                            <i class="fa-solid fa-leaf"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-800 leading-tight">
                                            {{ $item->product_name }}
                                        </p>
                                        @if($item->sku)
                                            <span class="text-[10px] text-gray-400 block mt-0.5">SKU: {{ $item->sku }}</span>
                                        @endif
                                        @if($item->variant)
                                            <span class="text-xs bg-amber-50 text-organicGold font-medium px-2 py-0.5 rounded-md mt-1 inline-block">
                                                {{ $item->variant->name }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-gray-800">
                                ₹{{ number_format($item->price, 2) }}
                            </td>
                            <td class="py-4 px-6 text-center text-gray-800 font-semibold">
                                {{ $item->quantity }}
                            </td>
                            <td class="py-4 px-6 text-right font-bold text-gray-800">
                                ₹{{ number_format($item->total, 2) }}
                            </td>
                            @if($order->status === 'delivered')
                                <td class="py-4 px-6 text-right">
                                    <button onclick="alert('Write a review feature is coming soon!')" class="text-organicGreen hover:underline font-bold text-xs bg-amber-50 px-3 py-1.5 rounded-lg border border-amber-200 hover:bg-amber-100 transition">
                                        <i class="fa-regular fa-star mr-1"></i> Write Review
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── DETAILS & TOTALS GRID ─────────────────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Shipping Details --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Shipping Details</h4>
            @if($order->shippingAddress)
                <div class="space-y-2 text-sm text-gray-600">
                    <p class="font-bold text-gray-800">{{ $order->shippingAddress->name }}</p>
                    <p>{{ $order->shippingAddress->address_line_1 }}</p>
                    @if($order->shippingAddress->address_line_2)
                        <p>{{ $order->shippingAddress->address_line_2 }}</p>
                    @endif
                    <p>{{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }}</p>
                    <p>{{ $order->shippingAddress->country }} - <span class="font-semibold">{{ $order->shippingAddress->postal_code }}</span></p>
                    <div class="pt-3 border-t border-gray-100 flex items-center space-x-2 text-xs">
                        <i class="fa-solid fa-phone text-gray-400"></i>
                        <span>{{ $order->shippingAddress->phone }}</span>
                    </div>
                </div>
            @else
                <p class="text-xs text-gray-400 italic">No shipping address recorded.</p>
            @endif
        </div>

        {{-- Payment Details --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm flex flex-col justify-between">
            <div>
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Payment Information</h4>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Payment Status:</span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full 
                            {{ $order->payment_status === 'paid' ? 'bg-green-50 text-green-600' : 'bg-yellow-50 text-yellow-600' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Method:</span>
                        <span class="font-semibold text-gray-800">
                            {{ $order->payment->payment_method ?? 'COD (Cash On Delivery)' }}
                        </span>
                    </div>
                    @if($order->payment && $order->payment->transaction_id)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Transaction ID:</span>
                            <span class="text-xs font-mono bg-gray-50 px-2 py-0.5 rounded text-gray-500">
                                {{ $order->payment->transaction_id }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
            
            @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <button onclick="alert('Proceeding to payments secure gateway...')" class="w-full text-center bg-organicGreen text-white hover:bg-opacity-95 text-xs py-2 rounded-xl font-bold transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-credit-card"></i>
                        <span>Pay Balance Now</span>
                    </button>
                </div>
            @endif
        </div>

        {{-- Pricing Breakdown --}}
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4">Price Summary</h4>
            <div class="space-y-3 text-sm text-gray-600">
                <div class="flex justify-between">
                    <span class="text-gray-400">Subtotal</span>
                    <span class="font-medium text-gray-800">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Shipping Charge</span>
                    <span class="font-medium text-gray-800">₹{{ number_format($order->shipping_charge, 2) }}</span>
                </div>
                @if($order->discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Discount</span>
                        <span class="font-medium">-₹{{ number_format($order->discount, 2) }}</span>
                    </div>
                @endif
                
                <div class="pt-3 border-t border-gray-100 flex justify-between items-center">
                    <span class="text-base font-bold text-gray-800">Total Amount</span>
                    <span class="text-xl font-extrabold text-organicGreen">
                        ₹{{ number_format($order->total_amount, 2) }}
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>

@push('styles')
<style>
    @media print {
        body {
            background: white !important;
            color: black !important;
        }
        header, aside, footer, button, form {
            display: none !important;
        }
        #print-area {
            max-width: 100% !important;
            width: 100% !important;
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
    }
</style>
@endpush
@endsection
