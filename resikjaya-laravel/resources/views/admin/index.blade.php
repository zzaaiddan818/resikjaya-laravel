<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Admin Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div class="dashboard-wrapper admin-dashboard-wrapper">
      @include('partials.admin-sidebar', ['active' => 'users'])

      <main class="dashboard-main admin-dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar admin-topbar">
          <div class="topbar-left">
            <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka sidebar">☰</button>
            <div class="content-header">
              <h1>Dashboard Admin</h1>
              <p class="header-subtitle">Menampilkan seluruh akun yang terdaftar di ResikJaya.</p>
            </div>
          </div>
        </div>

        @if (session('flash'))
          <div class="admin-alert">{{ session('flash') }}</div>
        @endif

        <section class="admin-summary-grid">
          <div class="stat-card"><div class="stat-icon">👥</div><div><h3>Total Akun</h3><p>{{ $totalAkun }}</p></div></div>
          <div class="stat-card"><div class="stat-icon">🧍</div><div><h3>Customer</h3><p>{{ $totalCustomer }}</p></div></div>
          <div class="stat-card"><div class="stat-icon">🧹</div><div><h3>Pekerja</h3><p>{{ $totalPekerja }}</p></div></div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head">
            <div>
              <h3>Data Semua Akun</h3>
              <p class="card-description">Akun admin, customer, dan pekerja.</p>
            </div>
          </div>

          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead>
                <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr>
              </thead>
              <tbody>
                @forelse ($users as $user)
                  <tr>
                    <td><div class="admin-user"><span class="admin-user-avatar">{{ strtoupper(substr($user->nama_lengkap, 0, 2)) }}</span><span>{{ $user->nama_lengkap }}</span></div></td>
                    <td>{{ $user->email }}</td>
                    <td><span class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                    <td><span class="status-badge {{ $user->status === 'active' ? 'status-approved' : 'status-process' }}">{{ $user->status }}</span></td>
                    <td>{{ optional($user->created_at)->format('d M Y H:i') }}</td>
                    <td>
                      @if ($user->id !== session('user_id'))
                        <form action="{{ route('admin.users.destroy') }}" method="post" onsubmit="return confirm('Yakin ingin menghapus akun ini?');">
                          @csrf
                          @method('DELETE')
                          <input type="hidden" name="user_id" value="{{ $user->id }}">
                          <button type="submit" class="action-btn" title="Hapus">🗑</button>
                        </form>
                      @else
                        <span style="font-size:13px;color:#64748b;">Akun aktif</span>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" style="text-align:center;padding:24px;">Belum ada data akun.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
    <script src="{{ asset('js/dashboard.js') }}"></script>
  </body>
</html>
