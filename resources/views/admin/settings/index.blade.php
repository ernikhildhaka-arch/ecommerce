@extends('admin.layouts.app')
@section('title', 'Settings — Abhinandan Admin')

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
    <div>
        <h1 style="font-family:var(--font-serif);font-size:26px;font-weight:600;color:var(--text-main);">Settings</h1>
        <p style="font-size:13px;color:var(--text-muted);margin-top:3px;">Home / System / Settings</p>
    </div>
</div>

<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
@csrf

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

    {{-- STORE SETTINGS --}}
    <div class="panel">
        <div class="panel-header">
            <h3><i class="ti ti-building-store" style="color:var(--color-primary);margin-right:8px;"></i>Store Settings</h3>
        </div>

        <div class="form-group">
            <label class="form-label">Store Name</label>
            <input type="text" name="store_name" class="form-control"
                   value="{{ $settings['store_name'] ?? 'Abhinandan' }}"
                   placeholder="Your store name">
        </div>

        <div class="form-group">
            <label class="form-label">Store Email</label>
            <input type="email" name="store_email" class="form-control"
                   value="{{ $settings['store_email'] ?? '' }}"
                   placeholder="admin@example.com">
        </div>

        <div class="form-group">
            <label class="form-label">Store Phone</label>
            <input type="text" name="store_phone" class="form-control"
                   value="{{ $settings['store_phone'] ?? '' }}"
                   placeholder="+91 98765 00000">
        </div>

        <div class="form-group">
            <label class="form-label">Store Address</label>
            <textarea name="store_address" class="form-control" rows="3"
                      placeholder="Full store address">{{ $settings['store_address'] ?? '' }}</textarea>
        </div>

        <div class="form-group">
            <label class="form-label">Currency Symbol</label>
            <input type="text" name="currency" class="form-control"
                   value="{{ $settings['currency'] ?? '₹' }}"
                   placeholder="₹">
        </div>

        <div class="form-group">
            <label class="form-label">Store Logo</label>
            @if(!empty($settings['store_logo']))
            <div style="margin-bottom:10px;">
                <img src="{{ asset('storage/'.$settings['store_logo']) }}"
                     style="height:60px;border-radius:8px;border:1px solid var(--border-color);">
            </div>
            @endif
            <input type="file" name="store_logo" class="form-control" accept="image/*">
        </div>
    </div>

    {{-- RIGHT COLUMN --}}
    <div style="display:flex;flex-direction:column;gap:20px;">

        {{-- PAYMENT SETTINGS --}}
        <div class="panel">
            <div class="panel-header">
                <h3><i class="ti ti-credit-card" style="color:#3b82f6;margin-right:8px;"></i>Payment Settings</h3>
            </div>

            <div class="form-group">
                <label class="form-label">Razorpay Key ID</label>
                <input type="text" name="razorpay_key" class="form-control"
                       value="{{ $settings['razorpay_key'] ?? '' }}"
                       placeholder="rzp_live_xxxxxxxxxxxx">
            </div>

            <div class="form-group">
                <label class="form-label">Razorpay Secret</label>
                <input type="password" name="razorpay_secret" class="form-control"
                       value="{{ $settings['razorpay_secret'] ?? '' }}"
                       placeholder="••••••••••••">
            </div>

            <div class="form-group">
                <label class="form-label">COD (Cash on Delivery)</label>
                <div class="switch-group">
                    <label class="switch">
                        <input type="checkbox" name="cod_enabled" value="1"
                               {{ ($settings['cod_enabled'] ?? '1') == '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <span style="font-size:13px;font-weight:500;color:var(--text-main);">Enable Cash on Delivery</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Shipping Charge (₹)</label>
                <input type="number" name="shipping_charge" class="form-control"
                       value="{{ $settings['shipping_charge'] ?? '0' }}"
                       placeholder="0">
            </div>

            <div class="form-group">
                <label class="form-label">Free Shipping Above (₹)</label>
                <input type="number" name="free_shipping_above" class="form-control"
                       value="{{ $settings['free_shipping_above'] ?? '500' }}"
                       placeholder="500">
            </div>
        </div>

        {{-- NOTIFICATION SETTINGS --}}
        <div class="panel">
            <div class="panel-header">
                <h3><i class="ti ti-bell" style="color:#f59e0b;margin-right:8px;"></i>Notification Settings</h3>
            </div>

            <div style="display:flex;flex-direction:column;gap:4px;">
                <div style="display:flex;align-items:center;justify-content:space-between;
                            padding:12px 0;border-bottom:1px solid var(--border-color);">
                    <div>
                        <div style="font-size:13px;font-weight:500;color:var(--text-main);">New Order Alerts</div>
                        <div style="font-size:11px;color:var(--text-muted);">Email notification on new order</div>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="notify_new_order" value="1"
                               {{ ($settings['notify_new_order'] ?? '1') == '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;
                            padding:12px 0;border-bottom:1px solid var(--border-color);">
                    <div>
                        <div style="font-size:13px;font-weight:500;color:var(--text-main);">Low Stock Alerts</div>
                        <div style="font-size:11px;color:var(--text-muted);">Alert when product stock is low</div>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="notify_low_stock" value="1"
                               {{ ($settings['notify_low_stock'] ?? '1') == '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;
                            padding:12px 0;">
                    <div>
                        <div style="font-size:13px;font-weight:500;color:var(--text-main);">New Customer Alerts</div>
                        <div style="font-size:11px;color:var(--text-muted);">Email on new registration</div>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="notify_new_customer" value="1"
                               {{ ($settings['notify_new_customer'] ?? '0') == '1' ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </div>

        {{-- SOCIAL MEDIA --}}
        <div class="panel">
            <div class="panel-header">
                <h3><i class="ti ti-share" style="color:#8b5cf6;margin-right:8px;"></i>Social Media</h3>
            </div>

            <div class="form-group">
                <label class="form-label"><i class="ti ti-brand-facebook"></i> Facebook</label>
                <input type="url" name="facebook" class="form-control"
                       value="{{ $settings['facebook'] ?? '' }}"
                       placeholder="https://facebook.com/yourpage">
            </div>

            <div class="form-group">
                <label class="form-label"><i class="ti ti-brand-instagram"></i> Instagram</label>
                <input type="url" name="instagram" class="form-control"
                       value="{{ $settings['instagram'] ?? '' }}"
                       placeholder="https://instagram.com/yourpage">
            </div>

            <div class="form-group">
                <label class="form-label"><i class="ti ti-brand-whatsapp"></i> WhatsApp</label>
                <input type="text" name="whatsapp" class="form-control"
                       value="{{ $settings['whatsapp'] ?? '' }}"
                       placeholder="+91 98765 00000">
            </div>
        </div>

    </div>
</div>

{{-- SAVE BUTTON --}}
<div style="margin-top:24px;display:flex;justify-content:flex-end;gap:10px;">
    <button type="reset" class="btn btn-secondary">
        <i class="ti ti-refresh"></i> Reset
    </button>
    <button type="submit" class="btn btn-primary" style="padding:12px 32px;">
        <i class="ti ti-check"></i> Save All Settings
    </button>
</div>

</form>

@endsection