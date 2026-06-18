@extends('admin.layouts.app')

@section('title', 'Order Details')

@section('content')

<div style="margin-bottom: 25px;">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">
        <i class="ti ti-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="grid-2">

    {{-- Order Items and Summary --}}
    <div style="display: flex; flex-direction: column; gap: 25px;">
        
        <div class="panel">
            <h3>Items in Order #{{ $order->order_number }}</h3>
            
            <table style="margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div style="font-weight: 600;">{{ $item->product->name ?? 'Deleted Product' }}</div>
                                <div style="font-size: 11px; color: var(--text-muted);">SKU: {{ $item->product->sku ?? 'N/A' }}</div>
                            </td>
                            <td>₹{{ number_format($item->price, 2) }}</td>
                            <td style="text-align: center;">{{ $item->quantity }}</td>
                            <td style="text-align: right; font-weight: 600;">₹{{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{-- Calculations Summary --}}
            <div style="margin-top: 25px; border-top: 1px solid var(--border-color); padding-top: 20px; display: flex; flex-direction: column; align-items: flex-end; gap: 8px;">
                <div style="display: flex; width: 250px; justify-content: space-between; font-size: 14px;">
                    <span style="color: var(--text-muted);">Subtotal:</span>
                    <span style="font-weight: 500;">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount > 0)
                    <div style="display: flex; width: 250px; justify-content: space-between; font-size: 14px; color: var(--color-danger);">
                        <span>Discount:</span>
                        <span>-₹{{ number_format($order->discount, 2) }}</span>
                    </div>
                @endif
                <div style="display: flex; width: 250px; justify-content: space-between; font-size: 14px;">
                    <span style="color: var(--text-muted);">Shipping:</span>
                    <span style="font-weight: 500;">₹{{ number_format($order->shipping_charge, 2) }}</span>
                </div>
                <div style="display: flex; width: 250px; justify-content: space-between; font-size: 18px; border-top: 2px solid var(--border-color); padding-top: 10px; margin-top: 5px;">
                    <span style="font-family: var(--font-serif); font-weight: 600;">Grand Total:</span>
                    <span style="font-family: var(--font-serif); font-weight: 600; color: var(--color-primary);">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Addresses --}}
        <div class="panel">
            <h3 style="margin-bottom: 15px;">Shipping & Billing Information</h3>
            <div class="form-row">
                <div>
                    <h4 style="font-size: 13px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px;">Shipping Address</h4>
                    @if($order->shippingAddress)
                        <p style="font-size: 14px; line-height: 1.5;">
                            <strong>{{ $order->shippingAddress->name }}</strong><br>
                            {{ $order->shippingAddress->address_line_1 }}<br>
                            @if($order->shippingAddress->address_line_2) {{ $order->shippingAddress->address_line_2 }}<br> @endif
                            {{ $order->shippingAddress->city }}, {{ $order->shippingAddress->state }} - {{ $order->shippingAddress->postal_code }}<br>
                            Country: {{ $order->shippingAddress->country }}<br>
                            Phone: {{ $order->shippingAddress->phone }}
                        </p>
                    @elseif($order->address)
                        {{-- Address fallback relation if shipment addresses are empty --}}
                        <p style="font-size: 14px; line-height: 1.5;">
                            <strong>{{ $order->address->full_name ?? '' }}</strong><br>
                            {{ $order->address->address_line_1 ?? '' }}<br>
                            {{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }} - {{ $order->address->postal_code ?? '' }}<br>
                            Phone: {{ $order->address->phone ?? '' }}
                        </p>
                    @else
                        <p style="color: var(--text-muted); font-size: 14px;">No shipping address details found.</p>
                    @endif
                </div>
                <div>
                    <h4 style="font-size: 13px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); margin-bottom: 8px;">Billing Address</h4>
                    @if($order->billingAddress)
                        <p style="font-size: 14px; line-height: 1.5;">
                            <strong>{{ $order->billingAddress->name }}</strong><br>
                            {{ $order->billingAddress->address_line_1 }}<br>
                            @if($order->billingAddress->address_line_2) {{ $order->billingAddress->address_line_2 }}<br> @endif
                            {{ $order->billingAddress->city }}, {{ $order->billingAddress->state }} - {{ $order->billingAddress->postal_code }}<br>
                            Country: {{ $order->billingAddress->country }}<br>
                            Phone: {{ $order->billingAddress->phone }}
                        </p>
                    @else
                        <p style="color: var(--text-muted); font-size: 14px;">Same as Shipping Address.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Order Status Updates --}}
    <div>
        <div class="panel">
            <h3>Manage Order</h3>
            
            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" style="margin-top: 20px;">
                @csrf
                @method('PATCH')
                
                <div class="form-group">
                    <label for="status">Fulfillment Status</label>
                    <select name="status" id="status">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="form-group" style="margin-top: 15px;">
                    <label for="payment_status">Payment Status</label>
                    <select name="payment_status" id="payment_status">
                        <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                    <i class="ti ti-device-floppy"></i> Update Statuses
                </button>
            </form>
        </div>

        <div class="panel">
            <h3>Customer Summary</h3>
            <div style="margin-top: 15px; font-size: 14px; display: flex; flex-direction: column; gap: 8px;">
                <div>
                    <span style="color: var(--text-muted);">Name:</span>
                    <span style="font-weight: 500; float: right;">{{ $order->user->name ?? 'Guest User' }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted);">Email:</span>
                    <span style="font-weight: 500; float: right;">{{ $order->user->email ?? 'N/A' }}</span>
                </div>
                <div>
                    <span style="color: var(--text-muted);">Join Date:</span>
                    <span style="font-weight: 500; float: right;">{{ $order->user->created_at ? $order->user->created_at->format('M Y') : 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
