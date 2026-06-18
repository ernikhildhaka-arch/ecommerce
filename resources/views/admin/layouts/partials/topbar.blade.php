<div class="topbar">

  <button class="tb-toggle" onclick="toggleSidebar()">
    <i class="ti ti-menu-2"></i>
  </button>

  <div class="tb-search">
    <i class="ti ti-search"></i>
    <input type="text" placeholder="Search...">
  </div>

  <div class="tb-right">

    <div class="tb-date" id="tb-date"></div>

    <div class="tb-btn" onclick="toggleDark()" title="Toggle Theme">
      <i class="ti ti-moon" id="dark-icon"></i>
    </div>

    <div class="tb-admin">
      <div class="tb-av">
        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
      </div>
      <span class="tb-aname">{{ auth()->user()->name ?? 'Admin' }}</span>
    </div>
    
    <form action="{{ route('logout') }}" method="POST" style="display: inline-block; margin: 0;">
      @csrf
      <button type="submit" class="tb-btn" title="Logout" style="border: none; background: none; font-size: 16px;">
        <i class="ti ti-logout"></i>
      </button>
    </form>

  </div>

</div>