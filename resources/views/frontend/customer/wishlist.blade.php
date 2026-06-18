{{--
    File: resources/views/frontend/customer/wishlist.blade.php
    Layout: resources/views/frontend/layouts/customer.blade.php
    Controller method: CustomerController@wishlist()
    Route: GET /wishlist  →  customer.wishlist
--}}

@extends('frontend.layouts.customer')

@section('title', 'My Wishlist')

@section('page-title', 'My Wishlist')

@section('content')
<div class="space-y-6">
    <div>
        <h3 class="text-lg font-bold text-gray-800">My Favourites</h3>
        <p class="text-xs text-gray-400 mt-1">Keep track of the organic goodies you love. Add them to your cart anytime!</p>
    </div>

    {{-- Wishlist Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @forelse($items as $item)
            @if($item->product)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 flex flex-col justify-between hover:shadow-md transition relative group">
                    
                    {{-- Wishlist Remove Button --}}
                    <div class="absolute top-3 right-3 z-10">
                        <form action="{{ route('customer.wishlist.remove') }}" method="POST"
                              class="wishlist-remove-form">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="wishlist_item_id" value="{{ $item->id }}">
                            <button type="submit" 
                                    class="w-8 h-8 rounded-full bg-white text-red-500 hover:bg-red-50 border border-gray-100 shadow-sm flex items-center justify-center transition"
                                    title="Remove from wishlist">
                                <i class="fa-solid fa-heart"></i>
                            </button>
                        </form>
                    </div>

                    {{-- Product Image --}}
                    <div class="w-full h-44 bg-amber-50 rounded-xl flex items-center justify-center text-organicGold text-4xl mb-4 overflow-hidden relative">
                        @if($item->product->main_image)
                            <img src="{{ asset('storage/' . $item->product->main_image) }}" 
                                 alt="{{ $item->product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        @else
                            <i class="fa-solid fa-leaf"></i>
                        @endif

                        @if($item->product->sale_price && $item->product->sale_price < $item->product->price)
                            <span class="absolute bottom-2 left-2 text-[10px] bg-organicGold text-white font-bold px-2 py-0.5 rounded-md uppercase tracking-wider">
                                Sale
                            </span>
                        @endif
                    </div>

                    {{-- Product Details --}}
                    <div class="space-y-1 mb-4 flex-1">
                        <h4 class="font-bold text-gray-800 text-sm truncate group-hover:text-organicGreen transition">
                            {{ $item->product->name }}
                        </h4>
                        
                        {{-- Price Display --}}
                        <div class="flex items-baseline space-x-2">
                            @if($item->product->sale_price && $item->product->sale_price < $item->product->price)
                                <span class="text-sm font-extrabold text-organicGreen">
                                    ₹{{ number_format($item->product->sale_price, 2) }}
                                </span>
                                <span class="text-xs text-gray-400 line-through">
                                    ₹{{ number_format($item->product->price, 2) }}
                                </span>
                            @else
                                <span class="text-sm font-extrabold text-organicGreen">
                                    ₹{{ number_format($item->product->price, 2) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Add to Cart Action --}}
                    <div>
                        <form method="POST" action="{{ route('cart.add') }}" class="ajax-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" 
                                    class="w-full bg-organicGreen text-white text-xs py-2.5 rounded-xl font-bold hover:bg-opacity-95 transition flex items-center justify-center space-x-2">
                                <i class="fa-solid fa-cart-shopping"></i>
                                <span>Add to Cart</span>
                            </button>
                        </form>
                    </div>

                </div>
            @endif
        @empty
            {{-- Empty Wishlist State --}}
            <div class="col-span-full bg-white text-center py-16 px-6 rounded-2xl border border-gray-100 shadow-sm">
                <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl animate-pulse">
                    <i class="fa-solid fa-heart"></i>
                </div>
                <h4 class="text-lg font-bold text-gray-800">Your Wishlist is Empty</h4>
                <p class="text-sm text-gray-400 mt-1 max-w-sm mx-auto">
                    You haven't saved any organic products to your wishlist yet. Explore our fresh collection and save your favourites!
                </p>
                <a href="{{ route('home') }}" 
                   class="bg-organicGreen text-white hover:bg-opacity-95 text-xs px-5 py-2.5 rounded-xl font-bold transition inline-flex items-center space-x-2 mt-6">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <span>Browse Organic Store</span>
                </a>
            </div>
        @endforelse
    </div>
</div>

{{-- Dynamic Toast Toast Notification --}}
<div id="toast-container" class="fixed bottom-5 right-5 z-50 space-y-2 pointer-events-none"></div>

@push('scripts')
<script>
document.addEventListener('submit', function(e) {
    if (e.target && e.target.classList.contains('ajax-cart-form')) {
        e.preventDefault();
        const form = e.target;
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        
        button.disabled = true;
        button.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs"></i> <span>Adding...</span>';

        fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                product_id: form.querySelector('input[name="product_id"]').value,
                quantity: form.querySelector('input[name="quantity"]').value
            })
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response not ok');
            return res.json();
        })
        .then(data => {
            if (data.success) {
                showToast(data.message || 'Product added to cart!', 'success');
            } else {
                showToast('Unable to add item. Please try again.', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Unable to add item. Please try again.', 'error');
        })
        .finally(() => {
            button.disabled = false;
            button.innerHTML = originalText;
        });
    }
});

function showToast(message, type) {
    // Use global toast if available
    if (window.showToast) return window.showToast(message, type || 'success');
    // Fallback inline toast
    type = type || 'success';
    const container = document.getElementById('toast-container');
    const toast = document.createElement('div');
    toast.className = `p-4 rounded-xl shadow-lg border text-sm font-semibold flex items-center space-x-2 transition duration-300 transform translate-y-2 opacity-0 pointer-events-auto max-w-sm whitespace-nowrap bg-white ${
        type === 'success' ? 'border-green-200 text-green-700 bg-green-50' : 'border-red-200 text-red-700 bg-red-50'
    }`;
    const icon = type === 'success' ? 'fa-solid fa-circle-check' : 'fa-solid fa-circle-exclamation';
    toast.innerHTML = `<i class="${icon}"></i> <span>${message}</span>`;
    if (container) container.appendChild(toast);
    setTimeout(() => { toast.classList.remove('translate-y-2', 'opacity-0'); }, 10);
    setTimeout(() => {
        toast.classList.add('translate-y-2', 'opacity-0');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}
</script>
@endpush
@endsection
