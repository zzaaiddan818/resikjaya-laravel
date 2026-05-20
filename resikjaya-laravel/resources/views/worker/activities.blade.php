<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Kegiatan Saya</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div class="dashboard-wrapper">
      @include('partials.worker-sidebar', ['active' => 'activities'])

      <main class="dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar">
          <div class="topbar-left">
            <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka sidebar">☰</button>
            <div class="content-header">
              <h1>Kegiatan Saya</h1>
              <p class="header-subtitle">Halaman ini disiapkan untuk daftar pekerjaan/kegiatan pekerja.</p>
            </div>
          </div>
        </div>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head">
            <div>
              <h3>Belum Ada Kegiatan</h3>
              <p class="card-description">Fitur penugasan pekerjaan bisa ditambahkan pada tahap migrasi berikutnya.</p>
            </div>
          </div>
          <p>Data pekerja aktif: <strong>{{ $worker->nama_lengkap }}</strong> — {{ $worker->email }}</p>
        </section>
      </main>
    </div>
    <script src="{{ asset('js/dashboard.js') }}"></script>
  </body>
</html>
