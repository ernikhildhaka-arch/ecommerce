@extends('admin.layouts.app')

@section('title', 'Coupons Management')

@section('content')

<div class="grid-2">

    {{-- Coupon List --}}
    <div class="panel">
        <h3>Active Coupons</h3>

        @if($coupons->count() > 0)
            <table style="margin-top: 15px;">
                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Discount</th>
                        <th>Expiry Date</th>
                        <th>Limit (Total / User)</th>
                        <th>Used</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($coupons as $coupon)
                        <tr>
                            <td><strong style="color: var(--color-primary); font-size: 15px;">{{ $coupon->code }}</strong></td>
                            <td style="font-weight: 600;">₹{{ number_format($coupon->discount_amount, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($coupon->expiry_date)->format('M d, Y') }}</td>
                            <td>
                                Max: {{ $coupon->usage_limit ?? 'Unlimited' }}<br>
                                User: {{ $coupon->usage_per_user ?? 'Unlimited' }}
                            </td>
                            <td style="font-weight: 600;">{{ $coupon->used_count }}</td>
                            <td>
                                <span class="badge badge-{{ $coupon->status ? 'success' : 'danger' }}">
                                    {{ $coupon->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td style="text-align: right;">
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" onsubmit="return confirmDelete(event, 'coupon')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="color: var(--text-muted); font-size: 14px; margin-top: 15px;">No coupons found in database.</p>
        @endif
    </div>

    {{-- Add Coupon Form --}}
    <div class="panel">
        <h3>Create Coupon</h3>

        <form action="{{ route('admin.coupons.store') }}" method="POST" style="margin-top: 20px;">
            @csrf

            <div class="form-group">
                <label for="code">Coupon Code *</label>
                <input type="text" name="code" id="code" class="form-control" placeholder="e.g. WELCOME100" required style="text-transform: uppercase;">
                @error('code')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="discount_amount">Discount Amount (₹) *</label>
                <input type="number" step="0.01" name="discount_amount" id="discount_amount" class="form-control" placeholder="e.g. 100.00" required>
                @error('discount_amount')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="expiry_date">Expiry Date *</label>
                <input type="date" name="expiry_date" id="expiry_date" class="form-control" required>
                @error('expiry_date')
                    <small style="color: var(--color-danger); font-weight: 500;">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="usage_limit">Usage Limit (Total)</label>
                <input type="number" name="usage_limit" id="usage_limit" class="form-control" placeholder="Leave blank for unlimited">
            </div>

            <div class="form-group">
                <label for="usage_per_user">Usage Per User Limit</label>
                <input type="number" name="usage_per_user" id="usage_per_user" class="form-control" placeholder="Leave blank for unlimited">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px;">
                <i class="ti ti-device-floppy"></i> Save Coupon
            </button>
        </form>
    </div>

</div>

@endsection