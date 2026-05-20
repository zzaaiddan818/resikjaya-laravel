<!doctype html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ResikJaya | Order</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('css/order.css') }}" />
</head>
<body>
  <header>
    <div class="container navbar">
      <div class="logo">Resik<span>Jaya</span></div>
      <nav class="nav-menu">
        <ul>
          <li><a href="{{ route('home') }}">Beranda</a></li>
          <li><a href="{{ route('orders.index') }}" class="active">Order</a></li>
          <li>
            <form action="{{ route('logout') }}" method="post" style="display:inline;">
              @csrf
              <button type="submit" style="background:none;border:0;cursor:pointer;font:inherit;color:inherit;">Logout</button>
            </form>
          </li>
        </ul>
      </nav>
    </div>
  </header>

  <section class="page-hero">
    <div class="container">
      <h1>Form Order Layanan</h1>
      <p>Silakan isi detail pesanan layanan kebersihan yang Anda butuhkan.</p>
    </div>
  </section>

  <main class="container">
    @if (session('success'))
      <div class="notice">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="notice notice-error">{{ $errors->first() }}</div>
    @endif

    <div class="grid-2">
      <div class="panel">
        <h2 class="panel-title">{{ $editOrder ? 'Edit Order' : 'Tambah Order' }}</h2>

        <form action="{{ $editOrder ? route('orders.update', $editOrder) : route('orders.store') }}" method="POST" class="form-stack">
          @csrf
          @if ($editOrder)
            @method('PUT')
          @endif

          <div>
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" required value="{{ old('nama', $editOrder->nama ?? $user->nama_lengkap) }}">
          </div>

          <div>
            <label for="telepon">No Telepon</label>
            <input type="text" id="telepon" name="telepon" required value="{{ old('telepon', $editOrder->telepon ?? $user->no_telepon) }}">
          </div>

          <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required value="{{ old('email', $editOrder->email ?? $user->email) }}">
          </div>

          <div>
            <label for="layanan">Jenis Layanan</label>
            @php $currentService = old('layanan', $editOrder->layanan ?? $selectedService); @endphp
            <select id="layanan" name="layanan" required>
              <option value="">Pilih layanan</option>
              @foreach ($services as $service)
                <option value="{{ $service }}" @selected($currentService === $service)>{{ $service }}</option>
              @endforeach
            </select>
          </div>

          <div>
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" required>{{ old('alamat', $editOrder->alamat ?? $user->alamat) }}</textarea>
          </div>

          <div>
            <label for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" required value="{{ old('tanggal', optional($editOrder?->tanggal)->format('Y-m-d')) }}">
          </div>

          <div>
            <label for="waktu">Waktu</label>
            <input type="time" id="waktu" name="waktu" required value="{{ old('waktu', $editOrder->waktu ?? '') }}">
          </div>

          <div>
            <label for="catatan">Catatan</label>
            <textarea id="catatan" name="catatan" placeholder="Tambahkan catatan jika ada">{{ old('catatan', $editOrder->catatan ?? '') }}</textarea>
          </div>

          <div class="action-row">
            <button type="submit" class="btn-primary">{{ $editOrder ? 'Update Order' : 'Simpan Order' }}</button>
            <a href="{{ route('orders.index') }}" class="btn-secondary">{{ $editOrder ? 'Batal Edit' : 'Reset Form' }}</a>
          </div>
        </form>
      </div>

      <div class="panel">
        <h2 class="panel-title">Daftar Order Saya</h2>

        @if ($orders->count() > 0)
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Pemesan</th>
                  <th>Layanan</th>
                  <th>Tanggal</th>
                  <th>Waktu</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($orders as $order)
                  <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->nama }}</td>
                    <td>{{ $order->layanan }}</td>
                    <td>{{ optional($order->tanggal)->format('d M Y') }}</td>
                    <td>{{ $order->waktu }}</td>
                    <td>
                      <a href="{{ route('orders.index', ['edit' => $order->id]) }}" class="btn-small">Edit</a>
                      <form action="{{ route('orders.destroy', $order) }}" method="post" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus order ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-small danger">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p>Belum ada order.</p>
        @endif
      </div>
    </div>
  </main>
</body>
</html>
