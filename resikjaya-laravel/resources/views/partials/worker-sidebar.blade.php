@php
  $initials = strtoupper(substr($worker->nama_lengkap, 0, 2));
@endphp
<aside class="main-sidebar" id="mainSidebar">
  <div class="sidebar-top">
    <div class="sidebar-brand">
      <span class="brand-icon">🫧</span>
      <span class="brand-text">ResikJaya</span>
    </div>
    <button class="sidebar-toggle sidebar-toggle-desktop" id="sidebarToggleDesktop" aria-label="Tutup sidebar" type="button">☰</button>
  </div>

  <div class="sidebar-profile-mini">
    <div class="mini-avatar">{{ $initials }}</div>
    <div class="mini-profile-text">
      <h3>{{ $worker->nama_lengkap }}</h3>
      <p>Pekerja Aktif</p>
    </div>
  </div>

  <nav class="sidebar-menu">
    <a href="{{ route('worker.dashboard') }}" class="sidebar-link {{ $active === 'dashboard' ? 'active' : '' }}">
      <span class="sidebar-icon">🏠</span>
      <span class="sidebar-label">Dashboard</span>
    </a>
    <a href="{{ route('worker.activities') }}" class="sidebar-link {{ $active === 'activities' ? 'active' : '' }}">
      <span class="sidebar-icon">🧾</span>
      <span class="sidebar-label">Kegiatan Saya</span>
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
