<aside class="main-sidebar" id="mainSidebar">
  <div class="sidebar-top">
    <div class="sidebar-brand">
      <span class="brand-icon">🫧</span>
      <span class="brand-text">ResikJaya</span>
    </div>
    <button class="sidebar-toggle sidebar-toggle-desktop" id="sidebarToggleDesktop" aria-label="Tutup sidebar" type="button">☰</button>
  </div>

  <div class="sidebar-profile-mini">
    <div class="mini-avatar">AD</div>
    <div class="mini-profile-text">
      <h3>Admin ResikJaya</h3>
      <p>Akses Penuh Sistem</p>
    </div>
  </div>

  <nav class="sidebar-menu admin-sidebar-menu">
    <a href="{{ route('admin.index') }}" class="sidebar-link {{ $active === 'users' ? 'active' : '' }}">
      <span class="sidebar-icon">👥</span>
      <span class="sidebar-label">Data Akun</span>
    </a>
    <a href="{{ route('admin.customers') }}" class="sidebar-link {{ $active === 'customers' ? 'active' : '' }}">
      <span class="sidebar-icon">🧍</span>
      <span class="sidebar-label">Customer</span>
    </a>
    <a href="{{ route('admin.workers') }}" class="sidebar-link {{ $active === 'workers' ? 'active' : '' }}">
      <span class="sidebar-icon">🧹</span>
      <span class="sidebar-label">Pekerja</span>
    </a>
  </nav>

  <div class="sidebar-bottom">
    <form action="{{ route('logout') }}" method="post">
      @csrf
      <button type="submit" class="sidebar-link logout-link" style="width:100%;border:0;cursor:pointer;text-align:left;">
        <span class="sidebar-icon">↩</span>
        <span class="sidebar-label">Logout</span>
      </button>
    </form>
  </div>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
