<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Dashboard Pekerja</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}" />
  </head>
  <body>
    <div class="dashboard-wrapper">
      @include('partials.worker-sidebar', ['active' => 'dashboard'])

      <main class="dashboard-main" id="dashboardMain">
        <div class="dashboard-topbar">
          <div class="topbar-left">
            <button class="mobile-menu-btn" id="mobileMenuBtn" type="button" aria-label="Buka sidebar">☰</button>
            <div class="content-header">
              <h1>Dashboard Pekerja</h1>
              <p class="header-subtitle">Selamat datang, {{ $worker->nama_lengkap }}.</p>
            </div>
          </div>
        </div>

        @if (session('flash_worker'))
          <div class="admin-alert">{{ session('flash_worker') }}</div>
        @endif

        @if ($errors->any())
          <div class="admin-alert">{{ $errors->first() }}</div>
        @endif

        <section class="admin-summary-grid">
          <div class="stat-card"><div class="stat-icon">✅</div><div><h3>Status Akun</h3><p>{{ ucfirst($worker->status) }}</p></div></div>
          <div class="stat-card"><div class="stat-icon">🧹</div><div><h3>Role</h3><p>Pekerja</p></div></div>
          <div class="stat-card"><div class="stat-icon">📅</div><div><h3>Tanggal Daftar</h3><p>{{ optional($worker->workerApplication?->created_at ?? $worker->created_at)->format('d M Y') }}</p></div></div>
        </section>

        <section class="dashboard-card primary-outline-card admin-table-card">
          <div class="admin-card-head">
            <div>
              <h3>Data Diri Pekerja</h3>
              <p class="card-description">Perbarui data diri pekerja jika ada perubahan.</p>
            </div>
          </div>

          <form action="{{ route('worker.profile.update') }}" method="post" class="form-stack">
            @csrf
            @method('PUT')

            <div>
              <label>Nama Lengkap</label>
              <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $worker->nama_lengkap) }}" required>
            </div>

            <div>
              <label>Email</label>
              <input type="email" name="email" value="{{ old('email', $worker->email) }}" required>
            </div>

            <div>
              <label>No Telepon</label>
              <input type="text" name="no_telepon" value="{{ old('no_telepon', $worker->no_telepon) }}" required>
            </div>

            <div>
              <label>Alamat</label>
              <textarea name="alamat" required>{{ old('alamat', $worker->alamat) }}</textarea>
            </div>

            <div>
              <label>NIK</label>
              <input type="text" name="nik_pekerja" value="{{ old('nik_pekerja', $worker->workerApplication?->nik_pekerja) }}" required>
            </div>

            <div>
              <label>Sumber Lowongan</label>
              <input type="text" name="sumber_lowongan" value="{{ old('sumber_lowongan', $worker->workerApplication?->sumber_lowongan) }}" required>
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan</button>
          </form>
        </section>
      </main>
    </div>
    <script src="{{ asset('js/dashboard.js') }}"></script>
  </body>
</html>
