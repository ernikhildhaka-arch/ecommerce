<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Abhinandan — Fresh Grocery')</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.44.0/tabler-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=Fraunces:ital,wght@0,600;1,500&display=swap" rel="stylesheet">

@php
    $storeName = \App\Models\Setting::where('key', 'store_name')->value('value') ?? 'Abhinandan';
@endphp

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --green: #1e4d2b;
    --green-light: #e8f5ee;
    --green-mid: #2e7d46;
    --gold: #d4af37;
    --text: #2b3a30;
    --muted: #6b7a70;
    --border: #e2e8e3;
    --bg: #f8faf7;
    --white: #ffffff;
    --font: 'DM Sans', sans-serif;
    --serif: 'Fraunces', serif;
    --radius: 12px;
    --shadow: 0 4px 20px rgba(30,77,43,0.08);
}

body { font-family: var(--font); color: var(--text); background: var(--bg); }
a { text-decoration: none; color: inherit; }
img { max-width: 100%; }

/* NAVBAR */
.navbar {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.nav-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
    height: 68px;
    display: flex;
    align-items: center;
    gap: 24px;
}
.nav-logo {
    font-family: var(--serif);
    font-size: 22px;
    color: var(--green);
    display: flex;
    align-items: center;
    gap: 8px;
    white-space: nowrap;
}
.nav-logo span { font-size: 24px; }
.nav-search {
    flex: 1;
    max-width: 480px;
    display: flex;
    align-items: center;
    background: var(--bg);
    border: 1.5px solid var(--border);
    border-radius: 8px;
    overflow: hidden;
    transition: border-color .2s;
}
.nav-search:focus-within { border-color: var(--green); }
.nav-search input {
    flex: 1;
    border: none;
    background: none;
    padding: 10px 14px;
    font: inherit;
    font-size: 14px;
    color: var(--text);
    outline: none;
}
.nav-search input::placeholder { color: var(--muted); }
.nav-search button {
    background: var(--green);
    border: none;
    color: white;
    padding: 10px 16px;
    cursor: pointer;
    font-size: 16px;
    transition: background .2s;
}
.nav-search button:hover { background: var(--green-mid); }
.nav-links {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-left: auto;
}
.nav-link {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    color: var(--text);
    transition: all .2s;
    white-space: nowrap;
}
.nav-link:hover { background: var(--green-light); color: var(--green); }
.nav-link i { font-size: 18px; }
.nav-cart {
    position: relative;
    background: var(--green);
    color: white !important;
    border-radius: 8px;
    padding: 8px 16px;
}
.nav-cart:hover { background: var(--green-mid) !important; color: white !important; }
.cart-count {
    position: absolute;
    top: -6px;
    right: -6px;
    background: var(--gold);
    color: var(--green);
    font-size: 10px;
    font-weight: 700;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* ANNOUNCEMENT BAR */
.announcement {
    background: var(--green);
    color: white;
    text-align: center;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: 500;
}
.announcement a { color: var(--gold); text-decoration: underline; }

/* CONTAINER */
.container { max-width: 1280px; margin: 0 auto; padding: 0 24px; }

/* FOOTER */
footer {
    background: var(--green);
    color: rgba(255,255,255,0.85);
    margin-top: 60px;
}
.footer-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 48px 24px 24px;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 32px;
}
.footer-brand .logo {
    font-family: var(--serif);
    font-size: 24px;
    color: white;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.footer-brand p { font-size: 13px; line-height: 1.7; opacity: .75; }
.footer-col h4 {
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: var(--gold);
    margin-bottom: 14px;
}
.footer-col a {
    display: block;
    font-size: 13px;
    opacity: .75;
    margin-bottom: 8px;
    transition: opacity .2s;
}
.footer-col a:hover { opacity: 1; }
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding: 16px 24px;
    text-align: center;
    font-size: 12px;
    opacity: .6;
    max-width: 1280px;
    margin: 0 auto;
}
.social-links { display: flex; gap: 10px; margin-top: 14px; }
.social-link {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: rgba(255,255,255,0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    color: white;
    transition: background .2s;
}
.social-link:hover { background: rgba(255,255,255,0.2); }

@media(max-width: 768px) {
    .footer-inner { grid-template-columns: 1fr 1fr; }
    .nav-search { display: none; }
}
@media(max-width: 480px) {
    .footer-inner { grid-template-columns: 1fr; }
}
</style>

@stack('styles')
</head>
<body>

{{-- ANNOUNCEMENT BAR --}}
<div class="announcement">
    🚚 Free delivery on orders above ₹500 &nbsp;|&nbsp;
    <a href="{{ route('home') }}">Shop Now</a>
</div>

{{-- NAVBAR --}}
<nav class="navbar">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="nav-logo">
            <span>🌿</span> {{ $storeName }}
        </a>

        <div class="nav-search">
            <input type="text" placeholder="Search fruits, vegetables, dairy…">
            <button><i class="ti ti-search"></i></button>
        </div>

        <div class="nav-links">
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="ti ti-device-dashboard"></i> Admin Panel
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="nav-link">
                        <i class="ti ti-user"></i> Dashboard
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-link" style="border:none;background:none;cursor:pointer;font:inherit;">
                        <i class="ti ti-logout"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link">
                    <i class="ti ti-user"></i> Login
                </a>
                <a href="{{ route('register') }}" class="nav-link" style="background:var(--green-light);color:var(--green);">
                    <i class="ti ti-user-plus"></i> Register
                </a>
            @endauth

            <a href="{{ route('cart.index') }}" class="nav-link nav-cart">
                <i class="ti ti-shopping-cart"></i> Cart
                <span class="cart-count">{{ auth()->check() ? (\App\Models\Cart::where('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0) : 0 }}</span>
            </a>
        </div>
    </div>
</nav>

{{-- PAGE CONTENT --}}
@yield('content')

{{-- FOOTER --}}
<footer>
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="logo"><span>🌿</span> {{ $storeName }}</div>
            <p>Fresh groceries delivered to your doorstep. Quality products at the best prices.</p>
            <div class="social-links">
                <a href="#" class="social-link"><i class="ti ti-brand-facebook"></i></a>
                <a href="#" class="social-link"><i class="ti ti-brand-instagram"></i></a>
                <a href="#" class="social-link"><i class="ti ti-brand-whatsapp"></i></a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="{{ route('home') }}">Home</a>
            <a href="#">Products</a>
            <a href="#">Categories</a>
            <a href="#">Offers</a>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            @auth
                @if(auth()->user()->role === 'customer')
                    <a href="{{ route('customer.dashboard') }}">My Dashboard</a>
                    <a href="{{ route('customer.orders') }}">My Orders</a>
                    <a href="{{ route('customer.profile') }}">My Profile</a>
                    <a href="{{ route('customer.wishlist') }}">My Wishlist</a>
                @else
                    <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
                @endif
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">My Orders</a>
                <a href="{{ route('login') }}">Profile</a>
            @endauth
        </div>
        <div class="footer-col">
            <h4>Support</h4>
            <a href="{{ route('contact') }}">Contact Us</a>
            <a href="{{ route('faq') }}">FAQ</a>
            <a href="{{ route('privacy') }}">Privacy Policy</a>
            <a href="{{ route('terms') }}">Terms of Service</a>
        </div>
    </div>
    <div class="footer-bottom">
        © {{ date('Y') }} {{ $storeName }}. All rights reserved. Made with ❤️ in India
    </div>
</footer>

@stack('scripts')

{{-- GLOBAL TOAST NOTIFICATION SYSTEM --}}
<div id="global-toast-container" style="position:fixed;bottom:24px;right:24px;z-index:99999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>
<script>
window.showToast = function(message, type) {
    type = type || 'success';
    var container = document.getElementById('global-toast-container');
    if (!container) return;
    var colors = {
        success: { bg: '#1e4d2b', icon: '\u2714' },
        error:   { bg: '#8b1c1c', icon: '\u2716' },
        warning: { bg: '#92600a', icon: '\u26a0' },
        info:    { bg: '#1a4a6e', icon: '\u2139' }
    };
    var c = colors[type] || colors.success;
    var toast = document.createElement('div');
    toast.style.cssText = 'background:'+c.bg+';color:#fff;padding:13px 18px 13px 16px;border-radius:12px;'
        +'font-size:14px;font-weight:500;pointer-events:auto;max-width:340px;'
        +'box-shadow:0 8px 32px rgba(0,0,0,0.22);display:flex;align-items:center;gap:10px;'
        +'opacity:0;transform:translateY(16px);transition:opacity .28s ease,transform .28s ease;'
        +'border-left:4px solid rgba(255,255,255,0.35);';
    toast.innerHTML = '<span style="font-size:17px;flex-shrink:0;">'+c.icon+'</span>'
        +'<span>'+message+'</span>'
        +'<button onclick="this.parentElement.remove()" style="background:none;border:none;color:rgba(255,255,255,0.7);cursor:pointer;font-size:16px;margin-left:8px;padding:0;line-height:1;">&#x2715;</button>';
    container.appendChild(toast);
    // Animate in
    requestAnimationFrame(function() {
        requestAnimationFrame(function() {
            toast.style.opacity = '1';
            toast.style.transform = 'translateY(0)';
        });
    });
    // Auto remove after 3.5s
    setTimeout(function() {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(16px)';
        setTimeout(function() { if (toast.parentNode) toast.parentNode.removeChild(toast); }, 300);
    }, 3500);
};
window.showCartToast = window.showToast;
</script>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.showToast("{{ session('success') }}", 'success');
    });
</script>
@endif
@if(session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        window.showToast("{{ session('error') }}", 'error');
    });
</script>
@endif
</body>
</html>