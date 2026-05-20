<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Gabung Sebagai Pekerja</title>
    <meta name="description" content="Formulir pendaftaran calon pekerja ResikJaya." />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  </head>
  <body class="worker-join-page">
    <header>
      <div class="container navbar auth-navbar">
        <div class="logo">Resik<span>Jaya</span></div>
        <nav class="auth-top-link">
          <a href="{{ route('home') }}#pekerja">Beranda</a>
        </nav>
      </div>
    </header>

    <main>
      @if (session('success'))
        <div class="container" style="margin-top: 24px;">
          <div class="admin-alert">
            <strong>{{ session('success') }}</strong>
          </div>
        </div>
      @endif

      @if ($errors->any())
        <div class="container" style="margin-top: 24px;">
          <div class="admin-alert">{{ $errors->first() }}</div>
        </div>
      @endif

      <section class="worker-join-section">
        <div class="container worker-join-shell">
          <div class="worker-form-card">
            <div class="worker-form-top">
              <div class="worker-form-top-left">
                <div class="worker-form-icon">🧹</div>
                <div>
                  <h1 class="worker-form-title">Gabung Sebagai Pekerja</h1>
                  <p class="worker-form-subtitle">Isi formulir pendaftaran calon pekerja ResikJaya.</p>
                </div>
              </div>

              <a href="{{ route('home') }}#pekerja" class="worker-form-close" aria-label="Tutup" title="Kembali">×</a>
            </div>

            <form action="{{ route('workers.join.store') }}" method="post">
              @csrf
              <div class="worker-form-grid">
                <div class="worker-form-group">
                  <label for="nama-pekerja">Nama lengkap sesuai KTP</label>
                  <input type="text" id="nama-pekerja" name="nama_pekerja" placeholder="Masukkan nama lengkap sesuai KTP" value="{{ old('nama_pekerja') }}" required />
                </div>

                <div class="worker-form-group">
                  <label for="nik-pekerja">NIK (Nomor Induk Kependudukan)</label>
                  <input type="text" id="nik-pekerja" name="nik_pekerja" placeholder="Masukkan NIK" value="{{ old('nik_pekerja') }}" required />
                </div>

                <div class="worker-form-group full-width">
                  <label for="alamat-pekerja">Alamat lengkap</label>
                  <textarea id="alamat-pekerja" name="alamat_pekerja" placeholder="Masukkan alamat lengkap" required>{{ old('alamat_pekerja') }}</textarea>
                </div>

                <div class="worker-form-group">
                  <label for="email-pekerja">Email</label>
                  <input type="email" id="email-pekerja" name="email_pekerja" placeholder="Masukkan email aktif" value="{{ old('email_pekerja') }}" required />
                </div>

                <div class="worker-form-group">
                  <label for="telepon-pekerja">No Telepon</label>
                  <input type="tel" id="telepon-pekerja" name="telepon_pekerja" placeholder="Masukkan nomor telepon" value="{{ old('telepon_pekerja') }}" required />
                </div>

                <div class="worker-form-group">
                  <label for="password-pekerja">Password</label>
                  <input type="password" id="password-pekerja" name="password_pekerja" placeholder="Minimal 8 karakter" required />
                </div>

                <div class="worker-form-group">
                  <label for="password-pekerja-confirmation">Konfirmasi Password</label>
                  <input type="password" id="password-pekerja-confirmation" name="password_pekerja_confirmation" placeholder="Ulangi password" required />
                </div>

                <div class="worker-form-group full-width">
                  <label for="sumber-lowongan">Dari mana mengetahui lowongan ini?</label>
                  <select id="sumber-lowongan" name="sumber_lowongan" required>
                    <option value="">Pilih sumber informasi</option>
                    <option value="Media Sosial" @selected(old('sumber_lowongan') === 'Media Sosial')>Media Sosial</option>
                    <option value="Teman/Keluarga" @selected(old('sumber_lowongan') === 'Teman/Keluarga')>Teman/Keluarga</option>
                    <option value="Website ResikJaya" @selected(old('sumber_lowongan') === 'Website ResikJaya')>Website ResikJaya</option>
                    <option value="Lainnya" @selected(old('sumber_lowongan') === 'Lainnya')>Lainnya</option>
                  </select>
                </div>
              </div>

              <div class="worker-form-actions">
                <a href="{{ route('home') }}#pekerja" class="worker-btn-secondary">Batal</a>
                <button type="submit" class="worker-btn-primary">Kirim Pendaftaran</button>
              </div>
            </form>
          </div>
        </div>
      </section>
    </main>
  </body>
</html>
