@extends('frontend.layouts.app')

@section('title', 'Order Placed Successfully — Abhinandan')

@push('styles')
<style>
    .ab-success-wrapper {
        max-width: 600px;
        margin: 60px auto;
        padding: 0 24px;
        text-align: center;
    }
    .ab-success-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 40px 30px;
        box-shadow: var(--shadow);
    }
    .ab-success-ico {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--green-light);
        color: var(--green);
        font-size: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 24px;
        border: 1px solid var(--border);
        animation: scaleIn 0.3s ease;
    }
    .ab-success-title {
        font-family: var(--serif);
        font-size: 28px;
        color: var(--green);
        margin-bottom: 12px;
        font-weight: 700;
    }
    .ab-success-subtitle {
        font-size: 14px;
        color: var(--muted);
        line-height: 1.6;
        margin-bottom: 30px;
    }
    .ab-success-details {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 20px;
        text-align: left;
        margin-bottom: 32px;
        font-size: 13px;
    }
    .ab-success-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        color: var(--text);
    }
    .ab-success-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .ab-success-row:first-child {
        padding-top: 0;
    }
    .ab-success-row.total {
        font-size: 16px;
        font-weight: 700;
        color: var(--green);
    }
    .ab-success-btns {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .ab-btn-block {
        width: 100%;
        text-align: center;
        justify-content: center;
    }

    @keyframes scaleIn {
        from { transform: scale(0.6); opacity: 0; }
        to   { transform: scale(1); opacity: 1; }
    }
</style>
@endpush

@section('content')

<div class="ab-success-wrapper">
    <div class="ab-success-card">
        
        <div class="ab-success-ico">
            <i class="fa-solid fa-circle-check"></i>
        </div>

        <h2 class="ab-success-title">Order Confirmed!</h2>
        <p class="ab-success-subtitle">
            Thank you for shopping with Abhinandan Chai & Spices. Your order has been placed successfully and is being prepared for shipment.
        </p>

        {{-- Order details card --}}
        <div class="ab-success-details">
            <div class="ab-success-row">
                <span class="text-gray-400">Order Number</span>
                <span>{{ $order->order_number }}</span>
            </div>
            <div class="ab-success-row">
                <span class="text-gray-400">Delivery Address</span>
                <span style="text-align: right; max-width: 60%;">
                    {{ $order->address->full_name }}, <br>
                    {{ $order->address->city }}, {{ $order->address->postal_code }}
                </span>
            </div>
            <div class="ab-success-row">
                <span class="text-gray-400">Payment Status</span>
                <span class="badge @if($order->payment_status === 'paid') badge-success @else badge-warning @endif" style="font-size: 11px;">
                    {{ strtoupper($order->payment_status) }}
                </span>
            </div>
            <div class="ab-success-row total">
                <span>Grand Total</span>
                <span>₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        {{-- Navigation links --}}
        <div class="ab-success-btns">
            <a href="{{ route('customer.orders') }}" class="ab-btn ab-btn-gold ab-btn-block">
                <i class="fa-solid fa-truck-ramp-box"></i> View & Track Order
            </a>
            <a href="{{ route('home') }}" class="ab-btn ab-btn-outline ab-btn-block" style="color: var(--green); border-color: var(--green);">
                Continue Shopping
            </a>
        </div>

    </div>
</div>

@endsection
