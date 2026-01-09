@extends('layouts.shop')

@section('title', 'Daftar')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card border-0 shadow-lg">
        <div class="card-body p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">Daftar Akun Baru</h2>
            <p class="text-muted">Buat akun untuk berbelanja</p>
          </div>

          @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
              <strong>Terjadi kesalahan!</strong>
              @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
              <label for="name" class="form-label fw-bold">Nama Lengkap</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
              @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-3">
              <label for="email" class="form-label fw-bold">Email</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
              @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-3">
              <label for="password" class="form-label fw-bold">Password</label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
              <small class="text-muted d-block mt-1">Minimal 8 karakter</small>
              @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-4">
              <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Password</label>
              <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required>
              @error('password_confirmation')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
              <i class="fas fa-user-plus me-2"></i>Daftar
            </button>
          </form>

          <hr class="my-4">

          <div class="text-center">
            <p class="text-muted mb-0">Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold text-primary">Login di sini</a></p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
