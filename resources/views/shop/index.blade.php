@extends('layouts.shop')

@section('title', 'Daftar Produk')

@php
use Illuminate\Support\Str;
@endphp

@section('content')
  <div class="row mb-4">
    <div class="col-md-6">
      <h2 class="mb-0"><i class="fas fa-box me-2 text-primary"></i>Koleksi Produk</h2>
    </div>
    <div class="col-md-6">
      <form action="{{ route('shop.index') }}" method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control search-box" placeholder="Cari produk..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
      </form>
    </div>
  </div>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
    @forelse($products as $product)
      <div class="col">
        <div class="card product-card position-relative h-100 shadow-sm hover-shadow transition">
          <!-- Product Image Section -->
          <div class="product-image-wrapper position-relative overflow-hidden" style="height: 250px; background-color: #f8f9fa;">
            @if($product->image)
              <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit: cover; transition: transform 0.3s ease;">
            @else
              <div class="w-100 h-100 d-flex align-items-center justify-content-center">
                <div class="text-center">
                  <i class="fas fa-image fa-3x text-muted mb-2"></i>
                  <p class="text-muted small">Belum ada gambar</p>
                </div>
              </div>
            @endif
          </div>

          <!-- Badge Baru -->
          <span class="product-badge position-absolute top-0 end-0 m-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); z-index: 10;">Baru</span>

          <!-- Card Body -->
          <div class="card-body d-flex flex-column">
            <!-- Category Badge -->
            <div class="mb-2">
              <span class="badge bg-info">{{ optional($product->category)->name ?? 'Umum' }}</span>
            </div>

            <!-- Product Name -->
            <h5 class="card-title fw-bold mb-2" style="min-height: 50px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
              {{ $product->name }}
            </h5>

            <!-- Product Description -->
            <p class="card-text text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
              {{ $product->description }}
            </p>

            <!-- Price and Rating Section -->
            <div class="mt-auto">
              <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
                <span class="product-price fw-bold text-primary" style="font-size: 1.25rem;">
                  Rp {{ number_format($product->price, 0, ',', '.') }}
                </span>
                <div class="text-warning">
                  <i class="fas fa-star"></i>
                  <span class="ms-1 small text-dark">(4.5)</span>
                </div>
              </div>

              <!-- Action Button -->
              <a href="{{ route('shop.show', $product->id) }}" class="btn btn-primary w-100 btn-sm fw-bold">
                <i class="fas fa-eye me-1"></i>Lihat Detail
              </a>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-info text-center" role="alert">
          <i class="fas fa-info-circle me-2"></i>Tidak ada produk yang ditemukan.
        </div>
      </div>
    @endforelse
  </div>

  <div class="d-flex justify-content-center">
    <nav>
      {{ $products->links() }}
    </nav>
  </div>
@endsection
