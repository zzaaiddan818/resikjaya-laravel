<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ResikJaya | Masuk</title>
    <meta name="description" content="Masuk ke akun ResikJaya untuk melanjutkan." />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  </head>
  <body class="auth-page">
    <header>
      <div class="container navbar auth-navbar">
        <div class="logo">Resik<span>Jaya</span></div>
        <nav class="auth-top-link">
          <a href="{{ route('home') }}#beranda">Beranda</a>
        </nav>
      </div>
    </header>

    <main>
      <section class="auth-section">
        <div class="container auth-container">
          <h1 class="auth-title">Masuk Akun</h1>
          <p class="auth-subtitle">Silakan login untuk melanjutkan</p>

          @if (session('success'))
            <div class="admin-alert">{{ session('success') }}</div>
          @endif

          @if ($errors->any())
            <div class="admin-alert">
              {{ $errors->first() }}
            </div>
          @endif

          <div class="auth-card">
            <form action="{{ route('login.process') }}" method="post">
              @csrf
              <input type="hidden" name="redirect" value="{{ old('redirect', $redirect) }}">

              <div class="auth-form-group">
                <label for="login-email">Email</label>
                <input type="email" id="login-email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" required />
              </div>

              <div class="auth-form-group">
                <label for="login-password">Password</label>
                <input type="password" id="login-password" name="password" placeholder="Masukkan password" required />
              </div>

              <div class="auth-checkbox-row">
                <input type="checkbox" id="remember-me" name="remember_me" />
                <label for="remember-me">Remember Me</label>
              </div>

              <button type="submit" class="auth-submit">Masuk Sekarang</button>

              <p class="auth-switch">
                Tidak punya akun? <a href="{{ route('register', $redirect ? ['redirect' => $redirect] : []) }}">Daftar</a>
              </p>
            </form>
          </div>
        </div>
      </section>
    </main>

    <footer class="auth-footer">
      <div class="container">
        <p><strong>© 2026 ResikJaya. Semua hak dilindungi.</strong></p>
        <p>Jasa Layanan Kebersihan Profesional untuk Rumah, Kantor, dan Tempat Usaha.</p>
      </div>
    </footer>
  </body>
</html>
