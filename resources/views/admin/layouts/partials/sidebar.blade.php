<nav class="sidebar" id="sidebar">

  <div class="sb-logo">
    <span class="sb-logo-icon">🌿</span>
    <div>
      <div class="sb-logo-text">
    {{ \App\Models\Setting::where('key', 'store_name')->value('value') ?? 'Abhinandan' }}
</div>
      <div class="sb-logo-sub">Admin Panel</div>
    </div>
  </div>

  <div class="sb-scroll">

    <div class="nav-sec">Main</div>

    <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="ti ti-layout-dashboard"></i>
      <span class="nav-label">Dashboard</span>
    </a>

    <div class="nav-sec">Catalog</div>

    <a href="{{ route('admin.products.index') }}" class="nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
      <i class="ti ti-package"></i>
      <span class="nav-label">Products</span>
    </a>

    <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
      <i class="ti ti-folder"></i>
      <span class="nav-label">Categories</span>
    </a>

    <a href="{{ route('admin.subcategories.index') }}" class="nav-item {{ request()->routeIs('admin.subcategories.*') ? 'active' : '' }}">
      <i class="ti ti-folders"></i>
      <span class="nav-label">Subcategories</span>
    </a>

    <a href="{{ route('admin.brands.index') }}" class="nav-item {{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">
      <i class="ti ti-brand-tabler"></i>
      <span class="nav-label">Brands</span>
    </a>

    <div class="nav-sec">Sales & Marketing</div>

    <a href="{{ route('admin.orders.index') }}" class="nav-item {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
      <i class="ti ti-shopping-cart"></i>
      <span class="nav-label">Orders</span>
    </a>

    <a href="{{ route('admin.coupons.index') }}" class="nav-item {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}">
      <i class="ti ti-ticket"></i>
      <span class="nav-label">Coupons</span>
    </a>

    <a href="{{ route('admin.banners.index') }}" class="nav-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
      <i class="ti ti-photo"></i>
      <span class="nav-label">Banners</span>
    </a>

    <div class="nav-sec">Management</div>

    <a href="{{ route('admin.customers.index') }}" class="nav-item {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
      <i class="ti ti-users"></i>
      <span class="nav-label">Customers</span>
    </a>

    <a href="{{ route('admin.support.index') }}" class="nav-item {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
      <i class="ti ti-help-circle"></i>
      <span class="nav-label">Support Tickets</span>
    </a>

    <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
      <i class="ti ti-settings"></i>
      <span class="nav-label">Settings</span>
    </a>

  </div>

</nav>