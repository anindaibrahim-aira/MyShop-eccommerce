@extends('layouts.shop')

@section('title', 'Keranjang Belanja')

@section('content')
  <div class="row mb-4">
    <div class="col-12">
      <h2 class="mb-0"><i class="fas fa-shopping-cart me-2 text-primary"></i>Keranjang Belanja</h2>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if(empty($cart) || count($cart) == 0)
        <div class="alert alert-info">Keranjang belanja kosong.</div>
      @else
        <div class="table-responsive">
          <table class="table align-middle">
            <thead>
              <tr>
                <th></th>
                <th>Produk</th>
                <th>Harga</th>
                <th style="width:150px;">Jumlah</th>
                <th>Subtotal</th>
                <th></th>
              </tr>
            </thead>
            <tbody id="cart-body">
              @foreach($cart as $item)
                <tr data-product-id="{{ $item['id'] }}">
                  <td style="width:120px;">
                    @if($item['image'])
                      <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}" class="img-fluid rounded" style="max-height:80px; object-fit:cover;">
                    @else
                      <div class="bg-light d-flex align-items-center justify-content-center" style="height:80px; width:100px;"></div>
                    @endif
                  </td>
                  <td>
                    <div class="fw-bold">{{ $item['name'] }}</div>
                  </td>
                  <td>Rp {{ number_format($item['price'],0,',','.') }}</td>
                  <td>
                    <form action="{{ route('cart.update') }}" method="POST" class="d-flex gap-2 align-items-center">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                      <input type="number" name="quantity" class="form-control form-control-sm qty-input" value="{{ $item['quantity'] }}" min="0" style="width:80px;">
                      <button class="btn btn-sm btn-primary" type="submit">Update</button>
                    </form>
                  </td>
                  <td class="row-subtotal">Rp {{ number_format($item['price'] * $item['quantity'],0,',','.') }}</td>
                  <td>
                    <form action="{{ route('cart.remove') }}" method="POST">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                      <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-end">
          <div class="card" style="width: 360px;">
            <div class="card-body">
              <h5 class="card-title">Ringkasan Belanja</h5>
              <div class="d-flex justify-content-between">
                <span>Subtotal</span>
                <strong id="cart-total">Rp {{ number_format($total,0,',','.') }}</strong>
              </div>
              <hr>
              @auth
                <a href="{{ route('checkout.index') }}" class="btn btn-success w-100">
                  <i class="fas fa-credit-card me-2"></i>Lanjut ke Pembayaran
                </a>
              @else
                <a href="{{ route('login') }}" class="btn btn-success w-100">
                  <i class="fas fa-sign-in-alt me-2"></i>Login untuk Checkout
                </a>
                <p class="text-muted text-center mt-3 small">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
              @endauth
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>

  @push('scripts')
  <script>
    // Live subtotal calculation on quantity change
    document.addEventListener('DOMContentLoaded', function(){
      function parseNumber(str){
        return Number(String(str).replace(/[^0-9\-]+/g, '')) || 0;
      }

      function formatIDR(num){
        return new Intl.NumberFormat('id-ID').format(num);
      }

      function recalc(){
        let total = 0;
        document.querySelectorAll('#cart-body tr').forEach(function(row){
          const priceText = row.querySelector('td:nth-child(3)').textContent || '';
          const price = parseNumber(priceText);
          const qtyInput = row.querySelector('.qty-input');
          const qty = Number(qtyInput.value) || 0;
          const subtotal = price * qty;
          total += subtotal;
          const subtotalCell = row.querySelector('.row-subtotal');
          if(subtotalCell) subtotalCell.textContent = 'Rp ' + formatIDR(subtotal);
        });
        const totalEl = document.getElementById('cart-total');
        if(totalEl) totalEl.textContent = 'Rp ' + formatIDR(total);
      }

      document.querySelectorAll('.qty-input').forEach(function(input){
        input.addEventListener('input', function(){
          recalc();
        });
      });

      recalc();
    });
  </script>
  @endpush

@endsection
