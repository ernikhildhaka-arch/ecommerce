@extends('admin.layouts.app')

@section('title', 'Customer Profile — ' . $user->name)

@section('content')

<div style="margin-bottom: 20px;">
    <a href="{{ route('admin.customers.index') }}" style="display: inline-flex; align-items: center; gap: 6px; color: var(--text-muted); text-decoration: none; font-size: 14px; font-weight: 600;">
        <i class="ti ti-arrow-left"></i> Back to Customers List
    </a>
</div>

<div class="grid-2">
    
    {{-- Left Panel — Profile Summary --}}
    <div class="panel" style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 20px; align-self: start;">
        <div style="width: 90px; height: 90px; border-radius: 50%; background: #1e4620; color: white; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; border: 4px solid var(--border); box-shadow: 0 4px 10px rgba(0,0,0,0.08);">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        
        <div>
            <h3 style="margin-bottom: 4px;">{{ $user->name }}</h3>
            <span class="badge badge-success" style="font-size: 11px; padding: 4px 10px;">CUSTOMER</span>
        </div>

        <div style="width: 100%; border-top: 1px solid var(--border); padding-top: 20px; display: flex; flex-direction: column; gap: 12px; text-align: left; font-size: 13px; font-weight: 600;">
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                <span style="color: var(--text-muted);">Email Address</span>
                <span style="color: var(--text);">{{ $user->email }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                <span style="color: var(--text-muted);">Phone Number</span>
                <span style="color: var(--text);">{{ $user->phone ?? 'Not Provided' }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; border-bottom: 1px solid var(--border); padding-bottom: 8px;">
                <span style="color: var(--text-muted);">Join Date</span>
                <span style="color: var(--text);">{{ $user->created_at->format('M d, Y') }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-bottom: 4px;">
                <span style="color: var(--text-muted);">Total Orders Placed</span>
                <span style="color: var(--text);">{{ $user->orders_count }} orders</span>
            </div>
        </div>
    </div>

    {{-- Right Panel — Saved Addresses & Order History --}}
    <div style="display: flex; flex-direction: column; gap: 24px;">
        
        {{-- Saved Addresses --}}
        <div class="panel">
            <h3>Saved Delivery Addresses</h3>
            
            @if($addresses->count() > 0)
                <div style="display: grid; grid-template-columns: 1fr; gap: 12px; margin-top: 15px;">
                    @foreach($addresses as $addr)
                        <div style="border: 1px solid var(--border); border-radius: 10px; padding: 15px; background: var(--bg); font-size: 13px; font-weight: 600; line-height: 1.5;">
                            <div style="color: var(--color-primary); font-size: 14px; font-weight: 700; margin-bottom: 6px;">
                                {{ $addr->full_name }} &nbsp;|&nbsp; <span style="color: var(--text-muted); font-size: 12px;">{{ $addr->phone }}</span>
                            </div>
                            <p style="color: var(--text); opacity: 0.85;">
                                {{ $addr->address_line_1 }}@if($addr->address_line_2), {{ $addr->address_line_2 }}@endif, <br>
                                {{ $addr->city }}, {{ $addr->state }} — <strong>{{ $addr->postal_code }}</strong>, {{ $addr->country }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 15px;">No saved delivery addresses found for this customer.</p>
            @endif
        </div>

        {{-- Order History --}}
        <div class="panel">
            <h3>Customer Order History</h3>

            @if($orders->count() > 0)
                <table style="margin-top: 15px; width: 100%;">
                    <thead>
                        <tr>
                            <th>Order No.</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th style="text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $ord)
                            <tr>
                                <td><strong style="color: var(--color-primary);">{{ $ord->order_number }}</strong></td>
                                <td>{{ $ord->created_at->format('M d, Y') }}</td>
                                <td style="font-weight: 600;">₹{{ number_format($ord->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge @if($ord->payment_status === 'paid') badge-success @else badge-warning @endif">
                                        {{ strtoupper($ord->payment_status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge @if($ord->status === 'pending') badge-warning @elseif($ord->status === 'delivered') badge-success @else badge-info @endif">
                                        {{ strtoupper($ord->status) }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.orders.show', $ord->id) }}" class="btn btn-primary btn-sm" title="View Order Details">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="pagination-wrapper" style="margin-top: 15px;">
                    {{ $orders->links() }}
                </div>
            @else
                <p style="color: var(--text-muted); font-size: 13px; margin-top: 15px;">This customer hasn't placed any orders yet.</p>
            @endif
        </div>

    </div>

</div>

@endsection
