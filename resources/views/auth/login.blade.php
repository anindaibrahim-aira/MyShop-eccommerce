@extends('layouts.shop')

@section('title', 'Login')

@section('content')
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card border-0 shadow-lg">
        <div class="card-body p-5">
          <div class="text-center mb-4">
            <h2 class="fw-bold">Login</h2>
            <p class="text-muted">Masuk ke akun Anda</p>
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

          @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
          @endif

          <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
              <label for="email" class="form-label fw-bold">Email</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
              @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="mb-4">
              <label for="password" class="form-label fw-bold">Password</label>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
              @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">
              <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
          </form>

          <hr class="my-4">

          <div class="text-center">
            <p class="text-muted mb-0">Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-primary">Daftar di sini</a></p>
          </div>

          <div class="mt-3">
            <small class="text-muted d-block text-center">
              <strong>Demo Login:</strong><br>
              Admin: admin@example.com / password<br>
              Customer: customer@example.com / password
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
