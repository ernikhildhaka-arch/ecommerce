@extends('frontend.layouts.app')

@section('title', 'Secure Checkout — Abhinandan')

@push('styles')
<style>
    .ab-checkout-wrapper {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 24px;
    }
    .ab-checkout-title {
        font-family: var(--serif);
        font-size: 32px;
        color: var(--green);
        margin-bottom: 30px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .ab-checkout-grid {
        display: grid;
        grid-template-columns: 1.8fr 1.2fr;
        gap: 32px;
        align-items: start;
    }
    .ab-checkout-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 20px;
        padding: 30px;
        box-shadow: var(--shadow);
        margin-bottom: 24px;
    }
    .ab-checkout-section-title {
        font-family: var(--serif);
        font-size: 20px;
        color: var(--green);
        margin-bottom: 20px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid var(--border);
        padding-bottom: 12px;
    }
    .ab-checkout-section-title span {
        font-size: 22px;
    }

    /* Address Selection Cards */
    .ab-addr-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .ab-addr-card {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 18px;
        cursor: pointer;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        transition: all 0.2s;
        position: relative;
    }
    .ab-addr-card:hover {
        border-color: var(--green-mid);
        background: var(--bg);
    }
    .ab-addr-card.active {
        border-color: var(--green);
        background: var(--green-light);
    }
    .ab-addr-card input[type="radio"] {
        margin-top: 4px;
        accent-color: var(--green);
    }
    .ab-addr-info h4 {
        font-size: 15px;
        font-weight: 700;
        color: var(--green);
        margin-bottom: 6px;
    }
    .ab-addr-info p {
        font-size: 13px;
        color: var(--text);
        line-height: 1.5;
        opacity: 0.85;
    }
    .ab-no-addr {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        color: var(--muted);
    }

    /* Payment Panel */
    .ab-pay-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    .ab-pay-card {
        border: 2px solid var(--border);
        border-radius: 12px;
        padding: 20px;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        text-align: center;
        transition: all 0.2s;
    }
    .ab-pay-card:hover {
        border-color: var(--green-mid);
        background: var(--bg);
    }
    .ab-pay-card.active {
        border-color: var(--green);
        background: var(--green-light);
    }
    .ab-pay-card i {
        font-size: 28px;
        color: var(--green);
    }
    .ab-pay-card.active i {
        color: var(--green);
    }
    .ab-pay-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--text);
    }
    .ab-pay-desc {
        font-size: 11px;
        color: var(--muted);
    }

    /* Coupon form */
    .ab-coupon-input-box {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }
    .ab-coupon-input {
        flex: 1;
        border: 1.5px solid var(--border);
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 700;
        outline: none;
        text-transform: uppercase;
        color: var(--text);
        background: var(--bg);
    }
    .ab-coupon-input:focus {
        border-color: var(--green);
    }
    .ab-coupon-btn {
        background: var(--green);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.2s;
    }
    .ab-coupon-btn:hover {
        background: var(--green-mid);
    }
    .ab-coupon-msg {
        font-size: 12px;
        font-weight: 600;
        margin-top: -12px;
        margin-bottom: 16px;
    }

    /* Checkout items */
    .ab-chk-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid var(--border);
        font-size: 13px;
        font-weight: 600;
    }
    .ab-chk-item:last-child {
        border-bottom: none;
    }
    .ab-chk-name {
        color: var(--green);
        max-width: 70%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .ab-chk-qty {
        color: var(--muted);
        font-size: 11px;
        margin-left: 6px;
    }

    @media(max-width: 991px) {
        .ab-checkout-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="ab-checkout-wrapper">
    <h2 class="ab-checkout-title">
        <span>🛡️</span> Secure Checkout
    </h2>

    <div class="ab-checkout-grid">
        
        {{-- Left Form Column --}}
        <div>
            <form action="{{ route('checkout.place') }}" method="POST" id="checkout-form">
                @csrf
                <input type="hidden" name="coupon_id" id="applied-coupon-id" value="">

                {{-- Section 1 — Shipping Address --}}
                <div class="ab-checkout-card">
                    <h3 class="ab-checkout-section-title">
                        <span>📍</span> Select Delivery Address
                    </h3>

                    @if($addresses->count() > 0)
                        <div class="ab-addr-grid">
                            @foreach($addresses as $key => $addr)
                                <div class="ab-addr-card @if($key === 0) active @endif" onclick="selectAddress(this)">
                                    <input type="radio" name="address_id" value="{{ $addr->id }}" @if($key === 0) checked @endif>
                                    <div class="ab-addr-info">
                                        <h4>{{ $addr->full_name }} <span class="text-xs font-semibold text-gray-400">({{ $addr->phone }})</span></h4>
                                        <p>
                                            {{ $addr->address_line_1 }}@if($addr->address_line_2), {{ $addr->address_line_2 }}@endif, <br>
                                            {{ $addr->city }}, {{ $addr->state }} — <strong>{{ $addr->postal_code }}</strong>, {{ $addr->country }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="ab-no-addr">
                            <i class="fa-solid fa-map-location-dot text-4xl text-gray-300 mb-3"></i>
                            <h4 class="font-bold text-gray-700 mb-1">No Saved Addresses Found</h4>
                            <p class="text-xs text-gray-400 mb-4">Please add a shipping address in your customer panel first to proceed with checkout.</p>
                            <a href="{{ route('customer.addresses.create') }}" class="ab-btn ab-btn-gold inline-flex py-2 px-4 text-xs">
                                <i class="fa-solid fa-plus"></i> Add Address
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Section 2 — Payment Method --}}
                <div class="ab-checkout-card">
                    <h3 class="ab-checkout-section-title">
                        <span>💳</span> Select Payment Method
                    </h3>

                    <div class="ab-pay-options" style="grid-template-columns: @if($codEnabled) 1fr 1fr @else 1fr @endif;">
                        {{-- COD --}}
                        @if($codEnabled)
                        <div class="ab-pay-card active" onclick="selectPayment(this, 'cod')">
                            <input type="radio" name="payment_method" value="cod" checked style="display: none;">
                            <i class="fa-solid fa-hand-holding-dollar"></i>
                            <div class="ab-pay-title">Cash on Delivery (COD)</div>
                            <div class="ab-pay-desc">Pay cash when package arrives</div>
                        </div>
                        @endif

                        {{-- Razorpay Mockup --}}
                        <div class="ab-pay-card @if(!$codEnabled) active @endif" onclick="selectPayment(this, 'razorpay')">
                            <input type="radio" name="payment_method" value="razorpay" @if(!$codEnabled) checked @endif style="display: none;">
                            <i class="fa-solid fa-credit-card"></i>
                            <div class="ab-pay-title">Online Payment (Razorpay)</div>
                            <div class="ab-pay-desc">Secure UPI, Cards, NetBanking</div>
                        </div>
                    </div>
                </div>

                @if($addresses->count() > 0)
                    <button type="submit" class="ab-checkout-btn" style="padding: 16px;">
                        <i class="fa-solid fa-shield-halved"></i> Place Order & Pay
                    </button>
                @endif
            </form>
        </div>

        {{-- Right Summary Column --}}
        <div>
            {{-- Coupon Section --}}
            <div class="ab-summary-card" style="margin-bottom: 24px; position: static;">
                <h3 class="ab-summary-title" style="font-size: 18px; margin-bottom: 15px;">Promo / Coupon Code</h3>
                <div class="ab-coupon-input-box">
                    <input type="text" id="coupon-code-input" class="ab-coupon-input" placeholder="e.g. ABHI100">
                    <button type="button" class="ab-coupon-btn" onclick="applyCouponCode()">Apply</button>
                </div>
                <div id="coupon-status-msg" class="ab-coupon-msg"></div>
            </div>

            {{-- Basket Summary --}}
            <div class="ab-summary-card" style="position: sticky; top: 100px;">
                <h3 class="ab-summary-title">Order Review</h3>

                <div style="max-height: 180px; overflow-y: auto; margin-bottom: 20px; border-bottom: 1px solid var(--border); padding-bottom: 10px;">
                    @foreach($cart->items as $item)
                        @if($item->product)
                            <div class="ab-chk-item">
                                <span class="ab-chk-name">
                                    {{ $item->product->name }} <span class="ab-chk-qty">x {{ $item->quantity }}</span>
                                </span>
                                <span>₹{{ number_format($item->price * $item->quantity, 2) }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>

                @php
                    $subtotal = $cart->items->sum(function($item) {
                        return $item->price * $item->quantity;
                    });
                    $shipping = $subtotal > 500 ? 0 : 50;
                    $tax = $subtotal * 0.05;
                    $total = $subtotal + $shipping + $tax;
                @endphp

                <div class="ab-summary-row">
                    <span>Subtotal</span>
                    <span>₹{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="ab-summary-row">
                    <span>Shipping Charge</span>
                    <span>{{ $shipping == 0 ? 'FREE' : '₹' . number_format($shipping, 2) }}</span>
                </div>
                <div class="ab-summary-row">
                    <span>GST (5%)</span>
                    <span>₹{{ number_format($tax, 2) }}</span>
                </div>
                <div class="ab-summary-row text-red-600 hidden" id="coupon-discount-row">
                    <span>Coupon Discount</span>
                    <span id="coupon-discount-val">- ₹0.00</span>
                </div>

                <div class="ab-summary-row total">
                    <span>Total Amount</span>
                    <span id="checkout-grand-total" data-base-total="{{ $total }}">₹{{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    function selectAddress(card) {
        document.querySelectorAll('.ab-addr-card').forEach(c => c.classList.remove('active'));
        card.classList.add('active');
        card.querySelector('input[type="radio"]').checked = true;
    }

    function selectPayment(card, method) {
        document.querySelectorAll('.ab-pay-card').forEach(c => c.classList.remove('active'));
        card.classList.add('active');
        card.querySelector('input[type="radio"]').checked = true;
    }

    function applyCouponCode() {
        const code = document.getElementById('coupon-code-input').value.trim();
        const msg = document.getElementById('coupon-status-msg');
        
        if (!code) {
            msg.textContent = 'Please enter a coupon code.';
            msg.className = 'ab-coupon-msg text-red-600';
            return;
        }

        fetch('{{ route("checkout.apply_coupon") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ code: code })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                msg.textContent = data.message;
                msg.className = 'ab-coupon-msg text-green-600';
                
                // Show discount row
                const discRow = document.getElementById('coupon-discount-row');
                discRow.classList.remove('hidden');
                document.getElementById('coupon-discount-val').textContent = '- ₹' + parseFloat(data.discount).toFixed(2);
                
                // Set hidden coupon_id inside form
                document.getElementById('applied-coupon-id').value = data.coupon_id;
                
                // Update grand total
                const grandTotalEl = document.getElementById('checkout-grand-total');
                const baseTotal = parseFloat(grandTotalEl.dataset.baseTotal);
                const newTotal = baseTotal - parseFloat(data.discount);
                grandTotalEl.textContent = '₹' + (newTotal < 0 ? 0 : newTotal).toFixed(2);
            } else {
                msg.textContent = data.message;
                msg.className = 'ab-coupon-msg text-red-600';
                
                // Hide discount row
                document.getElementById('coupon-discount-row').classList.add('hidden');
                document.getElementById('applied-coupon-id').value = '';
                
                // Reset grand total
                const grandTotalEl = document.getElementById('checkout-grand-total');
                const baseTotal = parseFloat(grandTotalEl.dataset.baseTotal);
                grandTotalEl.textContent = '₹' + baseTotal.toFixed(2);
            }
        })
        .catch(() => {
            msg.textContent = 'Unable to apply coupon. Try again.';
            msg.className = 'ab-coupon-msg text-red-600';
        });
    }
</script>
@endpush
