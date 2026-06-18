@extends('frontend.layouts.app')
@section('title', 'Your Basket — Abhinandan')

@push('styles')
<style>
.ab-cart-wrapper { max-width: 1200px; margin: 40px auto; padding: 0 24px; }
.ab-cart-title {
    font-family: var(--serif); font-size: 32px; color: var(--green);
    margin-bottom: 30px; font-weight: 700;
    display: flex; align-items: center; gap: 12px;
}
.ab-cart-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 32px; align-items: start; }
.ab-cart-card {
    background: var(--white); border: 1px solid var(--border);
    border-radius: 20px; padding: 24px; box-shadow: var(--shadow);
}
.ab-cart-table { width: 100%; border-collapse: collapse; }
.ab-cart-thead th {
    text-align: left; padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
    font-size: 13px; font-weight: 700;
    text-transform: uppercase; color: var(--muted); letter-spacing: .05em;
}
.ab-cart-row { border-bottom: 1px solid var(--border); }
.ab-cart-row:last-child { border-bottom: none; }
.ab-cart-item-cell { padding: 20px 0; display: flex; align-items: center; gap: 16px; }
.ab-cart-img {
    width: 80px; height: 80px; border-radius: 12px;
    background: var(--cream); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; flex-shrink: 0;
}
.ab-cart-img img { width: 100%; height: 100%; object-fit: cover; }
.ab-cart-name { font-size: 15px; font-weight: 700; color: var(--green); margin-bottom: 4px; }
.ab-cart-weight { font-size: 12px; color: var(--muted); }
.ab-cart-td { padding: 20px 0; font-size: 15px; font-weight: 600; color: var(--text); vertical-align: middle; }
.ab-qty-wrap {
    display: flex; align-items: center;
    border: 1px solid var(--border); border-radius: 8px;
    overflow: hidden; width: max-content; background: var(--cream);
}
.ab-qty-btn {
    background: none; border: none; width: 32px; height: 32px;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: var(--text); transition: background .2s;
}
.ab-qty-btn:hover { background: rgba(30,77,43,0.08); }
.ab-qty-input {
    width: 36px; height: 32px; border: none; background: none;
    text-align: center; font-size: 14px; font-weight: 700;
    color: var(--text); outline: none;
}
.ab-cart-remove {
    background: none; border: none; color: #ef4444;
    cursor: pointer; font-size: 18px; padding: 6px;
    border-radius: 6px; transition: all .2s;
}
.ab-cart-remove:hover { background: #fef2f2; transform: scale(1.1); }
.ab-summary-card {
    background: var(--white); border: 1px solid var(--border);
    border-radius: 20px; padding: 24px;
    box-shadow: var(--shadow); position: sticky; top: 100px;
}
.ab-summary-title { font-family: var(--serif); font-size: 22px; color: var(--green); margin-bottom: 20px; font-weight: 700; }
.ab-summary-row { display: flex; justify-content: space-between; font-size: 14px; color: var(--text); margin-bottom: 14px; font-weight: 500; }
.ab-summary-row.total {
    border-top: 1px solid var(--border); padding-top: 18px;
    font-size: 18px; font-weight: 700; color: var(--green);
    margin-top: 10px; margin-bottom: 24px;
}
.ab-checkout-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; background: var(--green); color: white;
    padding: 14px; border-radius: 10px; font-size: 15px; font-weight: 700;
    border: none; cursor: pointer; text-decoration: none; transition: background .2s;
}
.ab-checkout-btn:hover { background: var(--green-mid); color: white; }
.ab-cart-empty { text-align: center; padding: 60px 40px; }
.ab-cart-empty-ico { font-size: 64px; margin-bottom: 20px; }
.ab-cart-empty h3 { font-family: var(--serif); font-size: 24px; color: var(--green); margin-bottom: 12px; }
.ab-cart-empty p { color: var(--muted); font-size: 14px; margin-bottom: 24px; }
@media(max-width: 991px) { .ab-cart-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
<div class="ab-cart-wrapper">
    <h2 class="ab-cart-title"><span>🛒</span> Your Shopping Basket</h2>

    @if($cartItems && $cartItems->count() > 0)
        @php
            $subtotal = $cartItems->sum(fn($i) => $i->price * $i->quantity);
            $shipping = $subtotal > 500 ? 0 : 50;
            $tax      = round($subtotal * 0.05, 2);
            $total    = $subtotal + $shipping + $tax;
        @endphp

        <div class="ab-cart-grid">
            {{-- Items --}}
            <div class="ab-cart-card">
                <table class="ab-cart-table">
                    <thead class="ab-cart-thead">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th style="text-align:right">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $item)
                            @php
                                $emoji = '🛒';
                                $n = strtolower($item->product->name ?? '');
                                if(str_contains($n,'chai')||str_contains($n,'tea')) $emoji='☕';
                                elseif(str_contains($n,'masala')||str_contains($n,'powder')||str_contains($n,'spice')) $emoji='🌶️';
                                elseif(str_contains($n,'oil')||str_contains($n,'ghee')) $emoji='🫙';
                            @endphp
                            <tr class="ab-cart-row" id="cart-row-{{ $item->id }}">
                                <td>
                                    <div class="ab-cart-item-cell">
                                        <div class="ab-cart-img">
                                            @if($item->product && $item->product->main_image)
                                                <img src="{{ asset('storage/'.$item->product->main_image) }}" alt="{{ $item->product->name }}">
                                            @else
                                                <span style="font-size:32px">{{ $emoji }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="ab-cart-name">{{ $item->product->name ?? 'Product' }}</div>
                                            @if($item->product && $item->product->weight)
                                                <div class="ab-cart-weight">{{ $item->product->weight }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="ab-cart-td">₹{{ number_format($item->price, 2) }}</td>
                                <td class="ab-cart-td">
                                    <div class="ab-qty-wrap">
                                        <button type="button" class="ab-qty-btn" onclick="updateQty({{ $item->id }}, -1)">
                                            <i class="ti ti-minus"></i>
                                        </button>
                                        <input type="number" id="qty-{{ $item->id }}" class="ab-qty-input" value="{{ $item->quantity }}" readonly>
                                        <button type="button" class="ab-qty-btn" onclick="updateQty({{ $item->id }}, 1)">
                                            <i class="ti ti-plus"></i>
                                        </button>
                                    </div>
                                </td>
                                <td class="ab-cart-td" id="row-total-{{ $item->id }}">
                                    ₹{{ number_format($item->price * $item->quantity, 2) }}
                                </td>
                                <td style="text-align:right; vertical-align:middle;">
                                    <button class="ab-cart-remove" onclick="showCartRemoveConfirm({{ $item->id }})" title="Remove">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Summary --}}
            <div class="ab-summary-card">
                <h3 class="ab-summary-title">Order Summary</h3>
                <div class="ab-summary-row">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="ab-summary-row">
                    <span>Shipping</span>
                    <span>{{ $shipping == 0 ? 'FREE' : '₹'.number_format($shipping,2) }}</span>
                </div>
                <div class="ab-summary-row">
                    <span>GST (5%)</span>
                    <span>₹{{ number_format($tax, 2) }}</span>
                </div>
                <div class="ab-summary-row total">
                    <span>Total</span>
                    <span>₹{{ number_format($total, 2) }}</span>
                </div>
                <a href="{{ route('checkout') }}" class="ab-checkout-btn">
                    Proceed to Checkout <i class="ti ti-arrow-right"></i>
                </a>
            </div>
        </div>

    @else
        <div class="ab-cart-card ab-cart-empty">
            <div class="ab-cart-empty-ico">🌾</div>
            <h3>Your Basket is Empty</h3>
            <p>You haven't added any products yet.</p>
            <a href="{{ route('home') }}" style="display:inline-flex;align-items:center;gap:8px;background:var(--green);color:white;padding:12px 24px;border-radius:9px;font-weight:600;text-decoration:none;">
                <i class="ti ti-shopping-bag"></i> Browse Products
            </a>
        </div>
    @endif
</div>

<!-- Custom Cart Item Delete Confirmation Modal -->
<div id="cart-confirm-modal" style="position:fixed;inset:0;z-index:99999;background:rgba(0,0,0,0.4);backdrop-filter:blur(3px);display:none;align-items:center;justify-content:center;opacity:0;transition:opacity 0.2s ease;">
    <div style="background:#fff;border-radius:16px;padding:24px;max-width:380px;width:90%;box-shadow:0 12px 36px rgba(0,0,0,0.15);text-align:center;border:1px solid #e2e8e3;transform:translateY(10px);transition:transform 0.2s ease;" id="cart-confirm-box">
        <div style="width:48px;height:48px;border-radius:50%;background:#fdf2f2;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:22px;color:#dc3545;">
            <i class="ti ti-trash"></i>
        </div>
        <h3 style="font-size:16px;font-weight:700;color:#2b3a30;margin-bottom:8px;font-family:var(--font-serif);">Remove Item?</h3>
        <p style="font-size:13px;color:#6b7a70;line-height:1.5;margin-bottom:20px;">Are you sure you want to remove this item from your basket?</p>
        <div style="display:flex;gap:10px;justify-content:center;">
            <button id="cart-confirm-cancel" style="flex:1;padding:8px 16px;border-radius:10px;border:1px solid #e2e8e3;background:#fff;font-size:13px;font-weight:600;color:#6b7a70;cursor:pointer;">Cancel</button>
            <button id="cart-confirm-ok" style="flex:1;padding:8px 16px;border-radius:10px;border:none;background:#1e4d2b;font-size:13px;font-weight:600;color:#fff;cursor:pointer;">Remove</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function updateQty(itemId, change) {
    const input  = document.getElementById('qty-' + itemId);
    const curVal = parseInt(input.value);
    const newVal = curVal + change;

    if (newVal < 1) {
        showCartRemoveConfirm(itemId);
        return;
    }
    if (newVal > 20) return;
    input.value = newVal;

    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ item_id: itemId, quantity: newVal })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) cartCount.textContent = data.count;
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 700);
        } else {
            input.value = curVal;
            showToast('Update failed!', 'error');
        }
    })
    .catch(() => { input.value = curVal; showToast('Something went wrong!', 'error'); });
}

function removeItem(itemId) {
    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({ item_id: itemId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById('cart-row-' + itemId);
            if (row) row.remove();
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) cartCount.textContent = data.count;
            showToast(data.message, 'success');
            setTimeout(() => location.reload(), 700);
        }
    })
    .catch(() => showToast('Something went wrong!', 'error'));
}

function showToast(msg, type = 'success') {
    const old = document.querySelector('.ab-toast');
    if (old) old.remove();
    const t = document.createElement('div');
    t.className = 'ab-toast';
    t.style.cssText = `
        position:fixed;bottom:24px;right:24px;
        background:${type==='success'?'#1e4d2b':'#8b3a0f'};
        color:#fff;padding:13px 20px;border-radius:10px;
        font-size:14px;font-weight:500;z-index:9999;
        box-shadow:0 8px 24px rgba(0,0,0,.18);
        display:flex;align-items:center;gap:8px;
    `;
    t.innerHTML = `<i class="ti ti-${type==='success'?'circle-check':'alert-circle'}"></i> ${msg}`;
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 2500);
}

// Wire confirmation modal events
let _pendingRemoveId = null;

function showCartRemoveConfirm(itemId) {
    _pendingRemoveId = itemId;
    const modal = document.getElementById('cart-confirm-modal');
    const box = document.getElementById('cart-confirm-box');
    modal.style.display = 'flex';
    modal.offsetHeight; // trigger reflow
    modal.style.opacity = '1';
    box.style.transform = 'translateY(0)';
}

function hideCartRemoveConfirm() {
    const modal = document.getElementById('cart-confirm-modal');
    const box = document.getElementById('cart-confirm-box');
    modal.style.opacity = '0';
    box.style.transform = 'translateY(10px)';
    setTimeout(() => {
        modal.style.display = 'none';
        _pendingRemoveId = null;
    }, 200);
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('cart-confirm-cancel').addEventListener('click', hideCartRemoveConfirm);
    document.getElementById('cart-confirm-ok').addEventListener('click', () => {
        if (_pendingRemoveId) {
            removeItem(_pendingRemoveId);
        }
        hideCartRemoveConfirm();
    });
});
</script>
@endpush