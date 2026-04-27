<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sistem Manajemen Sepatu</title>
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />

</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">CIBADUYUT SHOES</a>
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-outline-warning btn-sm" data-bs-toggle="modal" data-bs-target="#wishlistModal"
            onclick="tampilkanWhislist()">
            Wishlist (<span id="wishlist-count">0</span>)
          </button>
          <button id="btn-theme" class="btn btn-outline-light btn-sm">Mode Gelap</button>
          @if(session('username'))
            <span class="text-light"><i class="fas fa-user-circle"></i> {{ session('username') }}</span>
            <a href="{{ route('logout') }}" class="btn btn-outline-danger btn-sm">Logout</a>
          @else
            <a href="{{ route('login') }}" class="btn btn-outline-success btn-sm">Login</a>
          @endif
        </div>
      </div>
    </div>
  </nav>
  <!-- Hero Section -->
  <div class="hero text-center text-white d-flex align-items-center">
    <div class="container">
      <h1>Sistem Manajemen Sepatu</h1>
      <p>Kelola Data sepatu dengan mudah</p>
    </div>
  </div>
  <!-- Dashboard -->
  <div class="container mt-5">
    <div class="row text-center">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5>Total Produk</h5>
            <h2>12</h2>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5>Stok Tersedia</h5>
            <h2>85</h2>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5>Kategori</h5>
            <h2>3</h2>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Daftar Sepatu -->
  <div class="container mt-5 mb-5">
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0">Daftar Sepatu</h3>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addProductModal">
        <i class="fas fa-plus"></i> Tambah Produk Baru
      </button>
    </div>
    
    <div class="row" id="container-barang">
      @foreach ($products as $item)
      <div class="col-md-4 mb-4">
        <div class="card h-100">
          <div class="card-body d-flex flex-column">
            <h5 class="card-title mt-2">{{ $item->product_name }}</h5>
            <div>
              <span class="badge bg-secondary mb-2">{{ $item->category->category_name }}</span>
            </div>
            <p class="card-text text-danger fs-5 fw-bold">
              Rp {{ number_format($item->product_price, 0, ',', '.') }}
            </p>
            <p class="card-text mb-4">Stok: {{ $item->product_stock }}</p>

            <div class="d-flex justify-content-between mt-auto">
              <button class="btn btn-primary btn-detail w-50 me-2">Beli</button>
              <button class="btn btn-outline-danger btn-wishlist w-50">Wishlist</button>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <div class="modal fade" id="wishlistModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Daftar Wishlist Saya</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <ul class="list-group" id="daftar-wishlist"></ul>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-danger" onclick="hapusWishlist()">Kosongkan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah Sepatu -->
  <div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addProductModalLabel">Tambah Sepatu</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('products.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Nama Sepatu</label>
              <input
                type="text"
                name="product_name"
                class="form-control"
                placeholder="Masukan nama sepatu" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Harga sepatu</label>
              <input
                type="number"
                name="product_price"
                class="form-control"
                placeholder="Masukan harga sepatu" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Stok</label>
              <input
                type="number"
                name="product_stock"
                class="form-control"
                placeholder="Masukan stok sepatu" required />
            </div>
            <div class="mb-3">
              <label class="form-label">Kategori</label>
              <select class="form-select" name="category_id" required>
                <option value="" disabled selected>Pilih Kategori</option>
                @foreach($category as $cat)
                  <option value="{{ $cat->category_id }}">{{ $cat->category_name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>