<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Data Customer</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div class="dashboard-wrapper admin-dashboard-wrapper">
      @include('partials.admin-sidebar', ['active' => 'customers'])

      <main class="dashboard-main admin-dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar admin-topbar">
          <div class="topbar-left">
            <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka sidebar">☰</button>
            <div class="content-header">
              <h1>Data Customer</h1>
              <p class="header-subtitle">Menampilkan akun customer ResikJaya.</p>
            </div>
          </div>
        </div>

        @if (session('flash'))
          <div class="admin-alert">{{ session('flash') }}</div>
        @endif

        <section class="admin-summary-grid">
          <div class="stat-card"><div class="stat-icon">🧍</div><div><h3>Total Customer</h3><p>{{ $totalCustomer }}</p></div></div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head"><div><h3>Daftar Customer</h3><p class="card-description">Data akun pelanggan.</p></div></div>
          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Gender</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($customers as $customer)
                  <tr>
                    <td><div class="admin-user"><span class="admin-user-avatar">{{ strtoupper(substr($customer->nama_lengkap, 0, 2)) }}</span><span>{{ $customer->nama_lengkap }}</span></div></td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->no_telepon ?: '-' }}</td>
                    <td>{{ $customer->alamat ?: '-' }}</td>
                    <td>{{ $customer->jenis_kelamin ?: '-' }}</td>
                    <td><span class="status-badge {{ $customer->status === 'active' ? 'status-approved' : 'status-process' }}">{{ $customer->status }}</span></td>
                    <td>
                      <form action="{{ route('admin.users.destroy') }}" method="post" onsubmit="return confirm('Yakin ingin menghapus akun customer ini?');">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="user_id" value="{{ $customer->id }}">
                        <button type="submit" class="action-btn" title="Hapus">🗑</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="7" style="text-align:center;padding:24px;">Belum ada customer.</td></tr>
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
