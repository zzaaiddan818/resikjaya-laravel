<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Data Pekerja</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div class="dashboard-wrapper admin-dashboard-wrapper">
      @include('partials.admin-sidebar', ['active' => 'workers'])

      <main class="dashboard-main admin-dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar admin-topbar">
          <div class="topbar-left">
            <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka sidebar">☰</button>
            <div class="content-header">
              <h1>Data Pekerja</h1>
              <p class="header-subtitle">Pendaftaran calon pekerja dan akun pekerja aktif.</p>
            </div>
          </div>
        </div>

        @if (session('flash'))
          <div class="admin-alert">{{ session('flash') }}</div>
        @endif

        <section class="admin-summary-grid">
          <div class="stat-card"><div class="stat-icon">🧹</div><div><h3>Akun Pekerja Aktif</h3><p>{{ $totalWorkerUsers }}</p></div></div>
          <div class="stat-card"><div class="stat-icon">📝</div><div><h3>Pendaftaran Pekerja</h3><p>{{ $totalApplications }}</p></div></div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head"><div><h3>Pendaftaran Calon Pekerja</h3><p class="card-description">Data dari formulir gabung sebagai pekerja.</p></div></div>
          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead><tr><th>Nama</th><th>NIK</th><th>Email</th><th>No Telepon</th><th>Sumber</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($applications as $application)
                  <tr>
                    <td><div class="admin-user"><span class="admin-user-avatar">{{ strtoupper(substr($application->nama_pekerja, 0, 2)) }}</span><span>{{ $application->nama_pekerja }}</span></div></td>
                    <td>{{ $application->nik_pekerja }}</td>
                    <td>{{ $application->email_pekerja }}</td>
                    <td>{{ $application->telepon_pekerja }}</td>
                    <td>{{ $application->sumber_lowongan }}</td>
                    <td><span class="status-badge {{ $application->status === 'approved' ? 'status-approved' : 'status-process' }}">{{ $application->status }}</span></td>
                    <td>
                      @if (!$application->user_id)
                        <form action="{{ route('admin.workers.approve') }}" method="post" style="margin-bottom:8px;">
                          @csrf
                          <input type="hidden" name="application_id" value="{{ $application->id }}">
                          <button type="submit" class="toolbar-btn toolbar-btn-primary" style="padding:10px 14px;">Buat Akun</button>
                        </form>
                      @else
                        <span style="color:#15803d;font-size:13px;font-weight:700;">Akun sudah dibuat</span>
                      @endif
                      <form action="{{ route('admin.workers.destroy') }}" method="post" onsubmit="return confirm('Yakin ingin menghapus data calon pekerja ini?');">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="application_id" value="{{ $application->id }}">
                        <button type="submit" class="action-btn" title="Hapus">🗑</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="7" style="text-align:center;padding:24px;">Belum ada pendaftaran calon pekerja.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card" style="margin-top:24px;">
          <div class="admin-card-head"><div><h3>Akun Pekerja Aktif</h3><p class="card-description">Pekerja yang sudah bisa login ke dashboard.</p></div></div>
          <div class="admin-table-wrapper">
            <table class="admin-table">
              <thead><tr><th>Nama</th><th>Email</th><th>No Telepon</th><th>Alamat</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody>
                @forelse ($workerUsers as $worker)
                  <tr>
                    <td><div class="admin-user"><span class="admin-user-avatar">{{ strtoupper(substr($worker->nama_lengkap, 0, 2)) }}</span><span>{{ $worker->nama_lengkap }}</span></div></td>
                    <td>{{ $worker->email }}</td>
                    <td>{{ $worker->no_telepon ?: '-' }}</td>
                    <td>{{ $worker->alamat ?: '-' }}</td>
                    <td><span class="status-badge {{ $worker->status === 'active' ? 'status-approved' : 'status-process' }}">{{ $worker->status }}</span></td>
                    <td>
                      <form action="{{ route('admin.users.destroy') }}" method="post" onsubmit="return confirm('Yakin ingin menghapus akun pekerja ini?');">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="user_id" value="{{ $worker->id }}">
                        <button type="submit" class="action-btn" title="Hapus">🗑</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" style="text-align:center;padding:24px;">Belum ada akun pekerja aktif.</td></tr>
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
