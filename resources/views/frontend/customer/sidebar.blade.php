{{--
    File: resources/views/frontend/customer/sidebar.blade.php
    Included by: resources/views/frontend/layouts/customer.blade.php
--}}

<aside id="customer-sidebar"
       class="fixed md:static inset-y-0 left-0 z-30
              w-64 bg-white border-r border-gray-200
              flex flex-col justify-between
              -translate-x-full md:translate-x-0
              transition-transform duration-300 ease-in-out">

    {{-- Brand --}}
    <div>
        <div class="p-6 border-b border-gray-100 flex flex-col items-center">
            <div class="w-12 h-12 bg-organicGreen rounded-full flex items-center justify-center text-white text-xl mb-2 font-bold">
                AO
            </div>
            <span class="text-lg font-bold text-organicGreen tracking-wide">ABHINANDAN</span>
            <span class="text-xs text-organicGold uppercase tracking-widest font-semibold">Organic</span>
        </div>

        {{-- Nav Links --}}
        <nav class="p-4 space-y-1">

            <a href="{{ route('customer.dashboard') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.dashboard') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-chart-pie w-5"></i>
                <span>Overview</span>
            </a>

            <a href="{{ route('customer.orders') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.orders*') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-box-open w-5"></i>
                <span>Orders</span>
            </a>

            <a href="{{ route('customer.wishlist') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.wishlist') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-heart w-5"></i>
                <span>Wishlist</span>
            </a>

            <a href="{{ route('customer.addresses') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.addresses*') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-location-dot w-5"></i>
                <span>Addresses</span>
            </a>

            <a href="{{ route('customer.notifications') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.notifications') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-bell w-5"></i>
                <span>Notifications</span>
                @if(isset($unreadNotifications) && $unreadNotifications > 0)
                    <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 leading-none">
                        {{ $unreadNotifications }}
                    </span>
                @endif
            </a>

            <a href="{{ route('customer.support') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.support*') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-headset w-5"></i>
                <span>Support</span>
            </a>

            <a href="{{ route('customer.settings') }}"
               class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                      {{ request()->routeIs('customer.settings') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                <i class="fa-solid fa-sliders w-5"></i>
                <span>Settings</span>
            </a>

            {{-- Divider --}}
            <div class="border-t border-gray-100 pt-2 mt-2">
                <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold px-4 mb-1">Shop</p>

                <a href="{{ route('home') }}"
                   class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium text-gray-600 hover:bg-gray-50">
                    <i class="fa-solid fa-store w-5"></i>
                    <span>Browse Store</span>
                </a>

                <a href="{{ route('cart.index') }}"
                   class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium
                          {{ request()->routeIs('cart*') ? 'bg-organicGreen text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                    <i class="fa-solid fa-cart-shopping w-5"></i>
                    <span>My Basket</span>
                    @php
                        $sidebarCartCount = \App\Models\Cart::where('user_id', auth()->id())->first()?->items()->sum('quantity') ?? 0;
                    @endphp
                    @if($sidebarCartCount > 0)
                        <span class="ml-auto bg-organicGold text-white text-xs rounded-full px-1.5 py-0.5 leading-none font-bold">
                            {{ $sidebarCartCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('checkout') }}"
                   class="w-full flex items-center space-x-3 px-4 py-3 rounded-xl transition font-medium text-gray-600 hover:bg-gray-50">
                    <i class="fa-solid fa-bag-shopping w-5"></i>
                    <span>Checkout</span>
                </a>
            </div>

        </nav>
    </div>

    {{-- User Footer --}}
    <div class="p-4 border-t border-gray-100 flex items-center justify-between">
        <a href="{{ route('customer.profile') }}" class="flex items-center space-x-3 min-w-0">
            <div class="w-9 h-9 rounded-full bg-organicGreen text-white flex items-center justify-center font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="text-sm font-semibold text-gray-700 truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400">Customer</p>
            </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-red-500 ml-3" title="Logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
            </button>
        </form>
    </div>

</aside>