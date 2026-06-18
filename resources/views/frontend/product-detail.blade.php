@extends('frontend.layouts.app')

@section('title', $product->name . ' — Abhinandan')

@push('styles')
<style>
    .ab-detail-wrapper {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 24px;
    }
    .ab-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--muted);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 24px;
        transition: color 0.2s;
    }
    .ab-back-btn:hover {
        color: var(--green);
    }
    .ab-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 40px;
        box-shadow: var(--shadow);
    }
    .ab-detail-img-box {
        background: var(--bg);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 400px;
        position: relative;
        overflow: hidden;
        border: 1px solid var(--border);
    }
    .ab-detail-img-box img {
        max-height: 380px;
        object-fit: contain;
        transition: transform 0.3s;
    }
    .ab-detail-img-box:hover img {
        transform: scale(1.05);
    }
    .ab-detail-wishlist {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--white);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--muted);
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: all 0.2s;
    }
    .ab-detail-wishlist:hover {
        transform: scale(1.1);
        color: #ef4444;
        border-color: #fca5a5;
        background: #fef2f2;
    }
    .ab-detail-wishlist.active {
        color: #ef4444;
        background: #fef2f2;
        border-color: #fca5a5;
    }
    .ab-badge-discount {
        position: absolute;
        top: 20px;
        left: 20px;
        background: var(--gold);
        color: #1a3d24;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 30px;
    }
    .ab-detail-info {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ab-detail-cat {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--gold);
        letter-spacing: 0.08em;
    }
    .ab-detail-title {
        font-family: var(--serif);
        font-size: 36px;
        color: var(--green);
        line-height: 1.2;
        margin: 8px 0 16px;
        font-weight: 700;
    }
    .ab-detail-weight {
        font-size: 14px;
        color: var(--muted);
        background: var(--bg);
        padding: 6px 12px;
        border-radius: 8px;
        display: inline-block;
        align-self: flex-start;
        font-weight: 600;
        border: 1px solid var(--border);
        margin-bottom: 24px;
    }
    .ab-detail-price-box {
        display: flex;
        align-items: baseline;
        gap: 16px;
        margin-bottom: 28px;
    }
    .ab-detail-sale-price {
        font-size: 32px;
        font-weight: 800;
        color: var(--green);
    }
    .ab-detail-orig-price {
        font-size: 18px;
        color: var(--muted);
        text-decoration: line-through;
    }
    .ab-detail-desc {
        font-size: 15px;
        color: var(--text);
        line-height: 1.7;
        margin-bottom: 30px;
        opacity: 0.85;
    }
    .ab-detail-actions {
        display: flex;
        gap: 16px;
        margin-bottom: 40px;
    }
    .ab-qty-selector {
        display: flex;
        align-items: center;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        overflow: hidden;
        background: var(--bg);
    }
    .ab-qty-btn {
        background: none;
        border: none;
        width: 44px;
        height: 44px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: var(--text);
        transition: background 0.2s;
    }
    .ab-qty-btn:hover {
        background: rgba(30,77,43,0.06);
    }
    .ab-qty-input {
        width: 48px;
        height: 44px;
        border: none;
        background: none;
        text-align: center;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        outline: none;
    }
    .ab-detail-add-btn {
        flex: 1;
        background: var(--green);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: background 0.2s, transform 0.1s;
    }
    .ab-detail-add-btn:hover {
        background: var(--green-mid);
    }
    .ab-detail-add-btn:active {
        transform: scale(0.98);
    }
    .ab-promise-card {
        border-top: 1px solid var(--border);
        padding-top: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .ab-promise-mini {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 600;
        color: var(--green);
    }
    .ab-promise-mini i {
        font-size: 16px;
        color: var(--gold);
    }

    /* Related Products */
    .ab-related-section {
        max-width: 1200px;
        margin: 80px auto 40px;
        padding: 0 24px;
    }
    .ab-related-title {
        font-family: var(--serif);
        font-size: 28px;
        color: var(--green);
        margin-bottom: 32px;
        font-weight: 700;
    }

    @media(max-width: 768px) {
        .ab-detail-grid {
            grid-template-columns: 1fr;
            gap: 32px;
            padding: 24px;
        }
        .ab-detail-img-box {
            min-height: 300px;
        }
        .ab-detail-img-box img {
            max-height: 280px;
        }
        .ab-detail-title {
            font-size: 28px;
        }
    }
</style>
@endpush

@section('content')

<div class="ab-detail-wrapper">
    {{-- Back to Shop --}}
    <a href="{{ route('home') }}" class="ab-back-btn">
        <i class="ti ti-arrow-left"></i> Back to Organic Store
    </a>

    {{-- Detail Card Grid --}}
    <div class="ab-detail-grid">
        
        {{-- Product Image Showcase --}}
        <div class="ab-detail-img-box">
            @php
                $discount = '';
                if($product->sale_price && $product->price > $product->sale_price) {
                    $pct = round((($product->price - $product->sale_price) / $product->price) * 100);
                    $discount = $pct . '% OFF';
                }
                $catName = $product->category->name ?? 'Abhinandan';
                $catSlug = $product->category->slug ?? '';
                $emoji = '🛒';
                if(str_contains($catSlug,'tea') || str_contains(strtolower($catName),'chai')) $emoji = '☕';
                elseif(str_contains($catSlug,'spice') || str_contains($catSlug,'masala')) $emoji = '🌶️';
                elseif(str_contains($catSlug,'oil') || str_contains($catSlug,'ghee')) $emoji = '🫙';
            @endphp

            @if($product->main_image)
                <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}">
            @else
                <div class="text-8xl select-none">{{ $emoji }}</div>
            @endif

            @if($discount)
                <span class="ab-badge-discount">{{ $discount }}</span>
            @endif

            {{-- Wishlist Heart Toggle Button --}}
            <button class="ab-detail-wishlist @auth @if(\App\Models\WishlistItem::whereHas('wishlist', function($q){$q->where('user_id', auth()->id());})->where('product_id', $product->id)->exists()) active @endif @endauth" 
                    id="wishlist-toggle-btn"
                    data-product-id="{{ $product->id }}"
                    title="Toggle Wishlist">
                @auth
                    @if(\App\Models\WishlistItem::whereHas('wishlist', function($q){$q->where('user_id', auth()->id());})->where('product_id', $product->id)->exists())
                        <i class="ti ti-heart-filled"></i>
                    @else
                        <i class="ti ti-heart"></i>
                    @endif
                @else
                    <i class="ti ti-heart"></i>
                @endauth
            </button>
        </div>

        {{-- Product Info Box --}}
        <div class="ab-detail-info">
            <div>
                <span class="ab-detail-cat">{{ $catName }}</span>
                <h2 class="ab-detail-title">{{ $product->name }}</h2>
                
                @if($product->weight)
                    <div class="ab-detail-weight">{{ $product->weight }}</div>
                @endif

                <div class="ab-detail-price-box">
                    <span class="ab-detail-sale-price">
                        ₹{{ number_format($product->sale_price ?? $product->price, 0) }}
                    </span>
                    @if($product->sale_price && $product->price > $product->sale_price)
                        <span class="ab-detail-orig-price">₹{{ number_format($product->price, 0) }}</span>
                    @endif
                </div>

                <p class="ab-detail-desc">
                    {{ $product->description ?? 'Experience premium freshness and authentic flavor with ' . $product->name . '. Direct from certified organic growers, carefully selected, and packaged using strict food-safety protocols to preserve original flavor, color, and absolute purity. Try it today!' }}
                </p>
            </div>

            <div>
                {{-- Add to Cart Form --}}
                <div class="ab-detail-actions">
                    <div class="ab-qty-selector">
                        <button type="button" class="ab-qty-btn" onclick="adjustQty(-1)"><i class="ti ti-minus"></i></button>
                        <input type="number" id="qty-input" class="ab-qty-input" value="1" min="1" max="20" readonly>
                        <button type="button" class="ab-qty-btn" onclick="adjustQty(1)"><i class="ti ti-plus"></i></button>
                    </div>

                    @auth
                        <button class="ab-detail-add-btn" id="add-to-cart-detail-btn" data-product-id="{{ $product->id }}">
                            <i class="ti ti-shopping-cart"></i> Add to Basket
                        </button>
                    @else
                        <a href="{{ route('login') }}" class="ab-detail-add-btn text-white">
                            <i class="ti ti-login"></i> Login to Add to Cart
                        </a>
                    @endauth
                </div>

                {{-- Promise Stripe --}}
                <div class="ab-promise-card">
                    <div class="ab-promise-mini">
                        <i class="fa-solid fa-ban"></i> No Chemicals
                    </div>
                    <div class="ab-promise-mini">
                        <i class="fa-solid fa-leaf"></i> 100% Organic
                    </div>
                    <div class="ab-promise-mini">
                        <i class="fa-solid fa-seedling"></i> Traditional Methods
                    </div>
                    <div class="ab-promise-mini">
                        <i class="fa-solid fa-thumbs-up"></i> Quality Guaranteed
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Related Products Section --}}
<section class="ab-related-section">
    <h3 class="ab-related-title">You May Also Like</h3>
    
    <div class="ab-prod-grid">
        @forelse($relatedProducts as $rel)
            @php
                $relDiscount = '';
                if($rel->sale_price && $rel->price > $rel->sale_price) {
                    $pct = round((($rel->price - $rel->sale_price) / $rel->price) * 100);
                    $relDiscount = $pct . '% OFF';
                }
                $relCatName = $rel->category->name ?? 'Abhinandan';
                $relCatSlug = $rel->category->slug ?? '';
                $relEmoji = '🛒';
                if(str_contains($relCatSlug,'tea') || str_contains(strtolower($relCatName),'chai')) $relEmoji = '☕';
                elseif(str_contains($relCatSlug,'spice') || str_contains($relCatSlug,'masala')) $relEmoji = '🌶️';
                elseif(str_contains($relCatSlug,'oil') || str_contains($relCatSlug,'ghee')) $relEmoji = '🫙';
            @endphp

            <div class="ab-prod-card">
                {{-- Wrap in link to show detail --}}
                <a href="{{ route('product.show', $rel->slug) }}" style="display: block; color: inherit;">
                    <div class="ab-prod-img">
                        @if($rel->main_image)
                            <img src="{{ asset('storage/'.$rel->main_image) }}" alt="{{ $rel->name }}">
                        @else
                            <div class="text-5xl" style="padding: 20px 0;">{{ $relEmoji }}</div>
                        @endif
                        @if($relDiscount)
                            <span class="ab-prod-discount">{{ $relDiscount }}</span>
                        @endif
                        <span class="ab-prod-catbadge">{{ $relCatName }}</span>
                    </div>
                </a>
                
                <div class="ab-prod-body">
                    <a href="{{ route('product.show', $rel->slug) }}" style="display: block; color: inherit;">
                        <div class="ab-prod-name">{{ $rel->name }}</div>
                    </a>
                    @if($rel->weight)
                        <div class="ab-prod-weight">{{ $rel->weight }}</div>
                    @endif
                    <div class="ab-prod-foot">
                        <div class="ab-prod-prices">
                            <span class="ab-prod-sale">
                                ₹{{ number_format($rel->sale_price ?? $rel->price, 0) }}
                            </span>
                            @if($rel->sale_price && $rel->price > $rel->sale_price)
                                <span class="ab-prod-orig">₹{{ number_format($rel->price, 0) }}</span>
                            @endif
                        </div>

                        {{-- ADD TO CART BUTTON --}}
                        @auth
                            <button class="ab-add-btn add-to-cart"
                                    data-product="{{ $rel->id }}"
                                    title="Add to Cart">
                                <i class="ti ti-plus"></i>
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="ab-add-btn" title="Login to add">
                                <i class="ti ti-plus"></i>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column:1/-1;padding:24px;border:1px solid var(--border);border-radius:8px;background:var(--white);">No related products found.</div>
        @endforelse
    </div>
</section>

@endsection

@push('scripts')
<script>
    function adjustQty(amount) {
        const input = document.getElementById('qty-input');
        let val = parseInt(input.value) + amount;
        if(val < 1) val = 1;
        if(val > 20) val = 20;
        input.value = val;
    }

    // Dynamic Add to Cart
    const addBtn = document.getElementById('add-to-cart-detail-btn');
    if(addBtn) {
        addBtn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const qty = document.getElementById('qty-input').value;
            const icon = this.querySelector('i');
            const self = this;

            icon.className = 'ti ti-loader';
            self.disabled = true;

            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ product_id: productId, quantity: qty })
            })
            .then(res => {
                if (res.status === 401) {
                    showCartToast('Please login to add items to your basket!', 'error');
                    setTimeout(() => window.location.href = '{{ route("login") }}', 1500);
                    throw new Error('Unauthenticated');
                }
                return res.json();
            })
            .then(data => {
                if(data.success) {
                    icon.className = 'ti ti-check';
                                       self.disabled = false;
                    setTimeout(() => {
                        icon.className = 'ti ti-shopping-cart';
                        self.style.background = '';
                    }, 1800);
                    const cartCount = document.querySelector('.cart-count');
                    if(cartCount) cartCount.textContent = data.count;
                    showCartToast(data.message, 'success');
                }
            })
            .catch((err) => {
                icon.className = 'ti ti-shopping-cart';
                self.disabled = false;
                if (err.message !== 'Unauthenticated') {
                    showCartToast('Something went wrong!', 'error');
                }
            });
        });
    }

    // Wishlist Toggle
    const wishBtn = document.getElementById('wishlist-toggle-btn');
    if(wishBtn) {
        wishBtn.addEventListener('click', function() {
            @auth
                const productId = this.dataset.productId;
                const self = this;
 
                fetch('{{ route("wishlist.toggle") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        const icon = self.querySelector('i');
                        if(data.in_wishlist) {
                            self.classList.add('active');
                            if(icon) icon.className = 'ti ti-heart-filled';
                        } else {
                            self.classList.remove('active');
                            if(icon) icon.className = 'ti ti-heart';
                        }
                        showCartToast(data.message, 'success');
                    }
                })
                .catch(() => {
                    showCartToast('Unable to update wishlist!', 'error');
                });
            @else
                window.location.href = '{{ route("login") }}';
            @endauth
        });
    }
</script>
@endpush
