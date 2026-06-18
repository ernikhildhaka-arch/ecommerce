@extends('admin.layouts.app')
@section('title', 'Orders — Abhinandan Admin')

@section('content')

{{-- PAGE HEADER --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-family:var(--font-serif);font-size:26px;font-weight:600;color:var(--text-main);">All Orders</h1>
        <p style="font-size:13px;color:var(--text-muted);margin-top:3px;">Home / Orders</p>
    </div>
    <a href="#" onclick="window.print()" class="btn btn-primary">
        <i class="ti ti-download"></i> Export
    </a>
</div>

{{-- FILTER BAR --}}
<div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;flex-wrap:wrap;">
    <a href="{{ route('admin.orders.index') }}"
       class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-secondary' }}">
        All ({{ $orders->count() }})
    </a>
    @foreach(['pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $val => $label)
    <a href="{{ route('admin.orders.index', ['status' => $val]) }}"
       class="btn btn-sm {{ request('status') == $val ? 'btn-primary' : 'btn-secondary' }}">
        {{ $label }}
    </a>
    @endforeach

    {{-- SEARCH + DATE --}}
    <form method="GET" action="{{ route('admin.orders.index') }}"
          style="margin-left:auto;display:flex;gap:8px;flex-wrap:wrap;">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Order ID or customer…"
               style="padding:7px 12px;border-radius:6px;border:1px solid var(--border-color);
                      background:var(--bg-panel);color:var(--text-main);font-size:13px;
                      outline:none;width:200px;">
        <input type="date" name="date" value="{{ request('date') }}"
               style="padding:7px 12px;border-radius:6px;border:1px solid var(--border-color);
                      background:var(--bg-panel);color:var(--text-main);font-size:13px;outline:none;">
        <button type="submit" class="btn btn-sm btn-primary">
            <i class="ti ti-search"></i>
        </button>
        @if(request()->hasAny(['search','date','status']))
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-secondary">
            <i class="ti ti-x"></i> Clear
        </a>
        @endif
    </form>
</div>

{{-- ORDERS TABLE --}}
<div class="panel" style="padding:0;overflow:hidden;">
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Order No.</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Subtotal</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th style="text-align:right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td style="font-weight:700;color:var(--color-primary);">
                        #{{ $order->order_number ?? $order->id }}
                    </td>
                    <td>
                        <div style="font-weight:500;">{{ $order->user->name ?? 'Guest' }}</div>
                        <div style="font-size:11px;color:var(--text-muted);">{{ $order->user->email ?? '' }}</div>
                    </td>
                    <td style="font-size:13px;color:var(--text-muted);">
                        {{ $order->created_at->format('d M Y') }}<br>
                        <span style="font-size:11px;">{{ $order->created_at->format('h:i A') }}</span>
                    </td>
                    <td>₹{{ number_format($order->subtotal, 2) }}</td>
                    <td style="color:var(--color-danger);">
                        -₹{{ number_format($order->discount, 2) }}
                    </td>
                    <td style="font-weight:700;">₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        @php
                            $payClass = match($order->payment_status ?? '') {
                                'paid'    => 'badge-success',
                                'pending' => 'badge-warning',
                                'failed'  => 'badge-danger',
                                default   => 'badge-warning'
                            };
                        @endphp
                        <span class="badge {{ $payClass }}">
                            {{ ucfirst($order->payment_status ?? 'Pending') }}
                        </span>
                    </td>
                    <td>
                        @php
                            $statusClass = match($order->status ?? '') {
                                'delivered'  => 'badge-success',
                                'shipped'    => 'badge-info',
                                'processing' => 'badge-warning',
                                'pending'    => 'badge-warning',
                                'cancelled'  => 'badge-danger',
                                default      => 'badge-warning'
                            };
                        @endphp
                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($order->status ?? 'Pending') }}
                        </span>
                    </td>
                    <td style="text-align:right;">
                        <a href="{{ route('admin.orders.show', $order->id) }}"
                           class="btn btn-secondary btn-sm">
                            <i class="ti ti-eye"></i> View
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:50px;color:var(--text-muted);">
                        <i class="ti ti-shopping-cart-off" style="font-size:36px;display:block;margin-bottom:10px;opacity:.4;"></i>
                        No orders found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection