@extends('layouts.shop')

@section('title', 'Checkout')

@section('content')
  <div class="row mb-4">
    <div class="col-12">
      <h2 class="mb-0"><i class="fas fa-credit-card me-2 text-primary"></i>Checkout Pesanan</h2>
    </div>
  </div>

  <div class="row">
    <div class="col-md-7">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Data Pengiriman</h5>
        </div>
        <div class="card-body">
          <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
            @csrf
            
            <div class="mb-3">
              <label for="name" class="form-label fw-bold">Nama Lengkap</label>
              <input type="text" class="form-control" id="name" value="{{ $user->name }}" readonly>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label fw-bold">Email</label>
              <input type="email" class="form-control" id="email" value="{{ $user->email }}" readonly>
            </div>

            <div class="mb-3">
              <label for="phone" class="form-label fw-bold">Nomor Telepon *</label>
              <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" id="phone" placeholder="08xxxxxxxxxx" required>
              @error('phone')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="address" class="form-label fw-bold">Alamat Pengiriman *</label>
              <textarea name="address" class="form-control @error('address') is-invalid @enderror" id="address" rows="3" placeholder="Jalan, Nomor, Kelurahan, Kecamatan" required></textarea>
              @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="city" class="form-label fw-bold">Kota *</label>
                <input type="text" name="city" class="form-control @error('city') is-invalid @enderror" id="city" placeholder="Jakarta, Bandung, dll" required>
                @error('city')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6 mb-3">
                <label for="postal_code" class="form-label fw-bold">Kode Pos *</label>
                <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror" id="postal_code" placeholder="12345" required>
                @error('postal_code')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <button type="submit" class="btn btn-success btn-lg w-100 mt-4">
              <i class="fas fa-check me-2"></i>Konfirmasi Pesanan
            </button>
          </form>
        </div>
      </div>
    </div>

    <div class="col-md-5">
      <div class="card sticky-top" style="top: 20px;">
        <div class="card-header">
          <h5 class="mb-0">Ringkasan Pesanan</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive mb-3">
            <table class="table table-sm table-borderless">
              <tbody>
                @foreach($cart as $item)
                  <tr>
                    <td class="text-start">{{ $item['name'] }} (x{{ $item['quantity'] }})</td>
                    <td class="text-end">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>

          <hr>

          <div class="mb-3">
            <div class="d-flex justify-content-between mb-2">
              <span>Subtotal</span>
              <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Ongkir</span>
              <strong>Rp 50.000</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span>Pajak</span>
              <strong>Rp {{ number_format($total * 0.1, 0, ',', '.') }}</strong>
            </div>
          </div>

          <hr>

          <div class="d-flex justify-content-between mb-3">
            <h6 class="mb-0">Total Bayar</h6>
            <h6 class="mb-0 text-success">Rp {{ number_format($total + 50000 + ($total * 0.1), 0, ',', '.') }}</h6>
          </div>

          <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Keranjang
          </a>
        </div>
      </div>
    </div>
  </div>

@endsection
