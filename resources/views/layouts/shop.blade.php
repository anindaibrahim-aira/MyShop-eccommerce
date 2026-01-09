<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Toko Online') | MyShop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
      :root {
        --primary-color: #2c3e50;
        --accent-color: #e74c3c;
        --secondary-color: #3498db;
      }

      body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fa;
      }

      .navbar {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      }

      .navbar-brand {
        font-size: 1.5rem;
        font-weight: 700;
        color: white !important;
      }

      .nav-link {
        color: rgb(16, 54, 105) !important;
        transition: all 0.3s ease;
        margin: 0 8px;
      }

      .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
      }

      .hero-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 60px 0;
        margin-bottom: 40px;
        border-radius: 0 0 20px 20px;
      }

      .hero-section h1 {
        font-weight: 700;
        font-size: 2.5rem;
        margin-bottom: 15px;
      }

      .hero-section p {
        font-size: 1.1rem;
        opacity: 0.9;
      }

      .product-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        height: 100%;
      }

      .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
      }

      .product-image {
        height: 220px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
      }

      .product-image-wrapper {
        position: relative;
        overflow: hidden;
        border-radius: 15px 15px 0 0;
      }

      .product-image-wrapper img {
        transition: transform 0.3s ease, filter 0.3s ease;
        width: 100%;
        height: 100%;
        object-fit: cover;
      }

      .product-card:hover .product-image-wrapper img {
        transform: scale(1.05);
        filter: brightness(1.05);
      }

      .hover-shadow {
        transition: all 0.3s ease;
      }

      .hover-shadow:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important;
      }

      .transition {
        transition: all 0.3s ease;
      }

      .product-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: var(--accent-color);
        color: white;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
      }

      .product-price {
        color: var(--accent-color);
        font-size: 1.5rem;
        font-weight: 700;
      }

      .btn-primary {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        transition: all 0.3s ease;
      }

      .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgb(252, 252, 252);
      }

      .btn-success {
        background: var(--accent-color);
        border: none;
        border-radius: 8px;
        padding: 12px 30px;
        font-weight: 600;
      }

      .btn-success:hover {
        background: #c0392b;
        transform: translateY(-2px);
      }

      .search-box {
        border-radius: 25px;
        border: 2px solid #e0e0e0;
        padding: 10px 20px;
        transition: all 0.3s ease;
      }

      .search-box:focus {
        border-color: var(--secondary-color);
        box-shadow: 0 0 0 0.2rem rgb(94, 162, 208);
      }

      footer {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 40px 0 20px;
        margin-top: 60px;
      }

      .footer-link {
        color: rgb(234, 232, 232);
        text-decoration: none;
        transition: all 0.3s ease;
      }

      .footer-link:hover {
        color: white;
        margin-left: 5px;
      }

      .pagination .page-link {
        color: var(--secondary-color);
        border-color: #ffffff;
      }

      .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        border-color: var(--secondary-color);
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
      <div class="container">
        <a class="navbar-brand" href="{{ route('shop.index') }}">
          <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 60px;" class="me-2">MyShop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('shop.index') }}"><i class="fas fa-home me-1"></i>Home</a></li>
            <!-- <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-heart me-1"></i>Favorit</a></li>
            <li class="nav-item"> -->
              <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                <i class="fas fa-shopping-cart me-1"></i>Keranjang
                @php
                  $cart = session('cart', []);
                  $cartCount = count($cart);
                @endphp
                @if($cartCount > 0)
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $cartCount }}</span>
                @endif
              </a>
            </li>
            @auth
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                  <i class="fas fa-user me-1"></i>{{ auth()->user()->name }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  @if(auth()->user()->role === 'admin')
                    <li><a class="dropdown-item" href="/admin"><i class="fas fa-lock me-2"></i>Dashboard Admin</a></li>
                  @endif
                  <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                    </form>
                  </li>
                </ul>
              </li>
            @else
              <li class="nav-item"><a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i>Login</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('register') }}"><i class="fas fa-user-plus me-1"></i>Daftar</a></li>
            @endauth
          </ul>
        </div>
      </div>
    </nav>

    @if(Route::currentRouteName() === 'shop.index')
      <div class="hero-section">
        <div class="container text-center">
          <h1><i class="fas fa-star me-2"></i>Selamat Datang di MyShop</h1>
          <p>Temukan produk berkualitas terbaik dengan harga terjangkau</p>
        </div>
      </div>
    @endif

    <main class="py-4">
      <div class="container">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        @yield('content')
      </div>
    </main>

    <footer>
      <div class="container">
        <div class="row mb-4">
          <div class="col-md-4">
            <h5><i class="fas fa-info-circle me-2"></i>Tentang Kami</h5>
            <p class="text-white-50">MyShop adalah toko online terpercaya yang menyediakan produk berkualitas dengan layanan terbaik.</p>
          </div>
          <div class="col-md-4">
            <h5><i class="fas fa-link me-2"></i>Tautan Cepat</h5>
            <ul class="list-unstyled">
              <li><a href="{{ route('shop.index') }}" class="footer-link"><i class="fas fa-arrow-right me-2"></i>Beranda</a></li>
              <li><a href="#" class="footer-link"><i class="fas fa-arrow-right me-2"></i>Kategori</a></li>
              <li><a href="#" class="footer-link"><i class="fas fa-arrow-right me-2"></i>Kontak</a></li>
            </ul>
          </div>
          <div class="col-md-4">
            <h5><i class="fas fa-share-alt me-2"></i>Ikuti Kami</h5>
            <div class="d-flex gap-3">
              <a href="#" class="footer-link"><i class="fab fa-facebook fa-lg"></i></a>
              <a href="#" class="footer-link"><i class="fab fa-instagram fa-lg"></i></a>
              <a href="#" class="footer-link"><i class="fab fa-twitter fa-lg"></i></a>
              <a href="#" class="footer-link"><i class="fab fa-youtube fa-lg"></i></a>
            </div>
          </div>
        </div>
        <hr class="bg-white-50">
        <div class="text-center text-white-50 small">
          <p>&copy; 2026 MyShop. Semua hak dilindungi. Powered by Laravel & Filament</p>
        </div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
