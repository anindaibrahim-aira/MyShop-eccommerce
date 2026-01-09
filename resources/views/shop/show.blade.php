@extends('layouts.shop')

@section('title', $product->name)

@section('content')
  <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary mb-4">
    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
  </a>

  <div class="row">
    <div class="col-md-5 mb-4">
      <div class="product-image rounded-3 shadow-sm" style="height: 400px; overflow: hidden;">
        @if($product->image)
          <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-100 h-100" style="object-fit:cover;">
        @else
          <i class="fas fa-image"></i>
        @endif
      </div>
    </div>
    <div class="col-md-7">
      <div class="mb-3">
        <span class="badge bg-info mb-2">{{ optional($product->category)->name ?? 'Umum' }}</span>
      </div>
      <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
      
      <div class="d-flex align-items-center mb-4">
        <div class="text-warning me-3">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star-half"></i>
        </div>
        <span class="text-muted">(4.5/5 - 128 ulasan)</span>
      </div>

      <div class="card border-light mb-4">
        <div class="card-body">
          <p class="text-muted mb-2">Harga</p>
          <h2 class="product-price mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
          
          <div class="mb-4">
            <label for="qty" class="form-label fw-bold">Jumlah:</label>
            <form action="{{ route('cart.add') }}" method="POST" class="d-flex align-items-center gap-2">
              @csrf
              <div class="input-group" style="width: 150px;">
                <button type="button" class="btn btn-outline-secondary qty-decrease">-</button>
                <input type="number" name="quantity" class="form-control text-center qty-input" value="1" min="1" id="qty">
                <button type="button" class="btn btn-outline-secondary qty-increase">+</button>
              </div>
              <input type="hidden" name="product_id" value="{{ $product->id }}">
              <button type="submit" class="btn btn-success"> <i class="fas fa-shopping-cart me-2"></i>Tambahkan ke Keranjang</button>
            </form>
          </div>

          <div class="d-grid gap-2">
            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-lg">Lihat Keranjang</a>
            <!-- <button class="btn btn-outline-danger btn-lg">
              <i class="fas fa-heart me-2"></i>Simpan ke Favorit -->
            </button>
          </div>
        </div>
      </div>

      <div class="card border-light">
        <div class="card-body">
          <h6 class="card-title fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Pengiriman</h6>
          <ul class="list-unstyled small">
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Pengiriman:</strong> Gratis ongkir ke seluruh Indonesia</li>
            <li class="mb-2"><i class="fas fa-check text-success me-2"></i><strong>Garansi:</strong> 30 hari uang kembali</li>
            <li><i class="fas fa-check text-success me-2"></i><strong>Stok:</strong> Tersedia (100+ item)</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-5">
    <div class="col-12">
      <ul class="nav nav-tabs" id="productTabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button class="nav-link active fw-bold" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
            <i class="fas fa-align-left me-2"></i>Deskripsi
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button class="nav-link fw-bold" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
            <i class="fas fa-comments me-2"></i>Ulasan (5)
          </button>
        </li>
      </ul>
      <div class="tab-content" id="productTabContent">
        <div class="tab-pane fade show active p-4" id="description" role="tabpanel">
          <p class="lead">{{ $product->description }}</p>
          <hr>
          <h6 class="fw-bold">Spesifikasi Produk</h6>
          <ul>
            <li>Kualitas premium</li>
            <li>Bahan terbaik</li>
            <li>Desain modern</li>
            <li>Tahan lama</li>
          </ul>
        </div>
        <div class="tab-pane fade p-4" id="reviews" role="tabpanel">
          <div class="mb-4">
            <h6 class="fw-bold mb-3">Ulasan Pelanggan</h6>
            <div class="d-flex mb-3 pb-3 border-bottom">
              <div class="me-3">
                <div class="text-warning small">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <p class="mb-1 fw-bold">Sangat Bagus!</p>
                <p class="text-muted small mb-1">Budi Santoso - 3 hari lalu</p>
                <p class="small">Produk berkualitas tinggi, pengiriman cepat, sangat puas dengan pembelian ini.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-5 mb-4">
    <div class="col-12">
      <h5 class="fw-bold mb-4"><i class="fas fa-fire me-2 text-danger"></i>Produk Terkait</h5>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        @for($i = 1; $i <= 4; $i++)
          <div class="col">
            <div class="card product-card">
              <div class="product-image">
                <i class="fas fa-image"></i>
              </div>
              <div class="card-body d-flex flex-column">
                <h6 class="card-title">Produk Terkait {{ $i }}</h6>
                <p class="text-muted small mb-2">Rp 150.000</p>
                <a href="#" class="btn btn-primary btn-sm mt-auto"><i class="fas fa-eye me-1"></i>Lihat</a>
              </div>
            </div>
          </div>
        @endfor
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function(){
    const qtyInput = document.querySelector('.qty-input');
    const qtyIncrease = document.querySelector('.qty-increase');
    const qtyDecrease = document.querySelector('.qty-decrease');

    if(qtyIncrease && qtyDecrease && qtyInput) {
      qtyIncrease.addEventListener('click', function(){
        qtyInput.value = Math.max(1, parseInt(qtyInput.value) + 1);
      });

      qtyDecrease.addEventListener('click', function(){
        qtyInput.value = Math.max(1, parseInt(qtyInput.value) - 1);
      });
    }
  });
</script>
@endpush
