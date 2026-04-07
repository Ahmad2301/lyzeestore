@extends('layouts.customer')

@section('title', 'Register - LyzeeStore')

@section('content')
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center" style="background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);">
    <div class="row w-100 justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0" style="background: rgba(26, 26, 46, 0.9); border: 1px solid rgba(0, 255, 255, 0.3); backdrop-filter: blur(10px);">
                <div class="card-header text-center border-0 py-4" style="background: rgba(15, 15, 26, 0.8);">
                    <h3 class="mb-0" style="color: #00ffff; font-family: 'Orbitron', monospace; font-weight: 700;">
                        <i class="fas fa-user-plus me-2"></i>Register
                    </h3>
                    <p class="text-muted mb-0 mt-2" style="color: rgba(255, 255, 255, 0.7) !important;">Buat akun LyzeeStore baru</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('customer.register.post') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label" style="color: #00ffff; font-weight: 500;">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(0, 255, 255, 0.1); border: 1px solid rgba(0, 255, 255, 0.3); color: #00ffff;">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                       style="background: rgba(26, 26, 46, 0.8); border: 1px solid rgba(0, 255, 255, 0.3); color: #ffffff;"
                                       placeholder="Masukkan nama lengkap Anda">
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label" style="color: #00ffff; font-weight: 500;">Email</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(0, 255, 255, 0.1); border: 1px solid rgba(0, 255, 255, 0.3); color: #00ffff;">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required autocomplete="email"
                                       style="background: rgba(26, 26, 46, 0.8); border: 1px solid rgba(0, 255, 255, 0.3); color: #ffffff;"
                                       placeholder="Masukkan email Anda">
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label" style="color: #00ffff; font-weight: 500;">Password</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(0, 255, 255, 0.1); border: 1px solid rgba(0, 255, 255, 0.3); color: #00ffff;">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="new-password"
                                       style="background: rgba(26, 26, 46, 0.8); border: 1px solid rgba(0, 255, 255, 0.3); color: #ffffff;"
                                       placeholder="Masukkan password Anda">
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label" style="color: #00ffff; font-weight: 500;">Konfirmasi Password</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background: rgba(0, 255, 255, 0.1); border: 1px solid rgba(0, 255, 255, 0.3); color: #00ffff;">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password_confirmation" type="password" class="form-control"
                                       name="password_confirmation" required autocomplete="new-password"
                                       style="background: rgba(26, 26, 46, 0.8); border: 1px solid rgba(0, 255, 255, 0.3); color: #ffffff;"
                                       placeholder="Konfirmasi password Anda">
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" style="background: linear-gradient(45deg, #00ffff, #ff00ff); border: 1px solid rgba(0, 255, 255, 0.3); font-weight: 600; transition: all 0.3s ease;">
                                <i class="fas fa-user-plus me-2"></i>Daftar
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="mb-0" style="color: rgba(255, 255, 255, 0.7);">Sudah punya akun?
                            <a href="{{ route('customer.login') }}" class="text-decoration-none" style="color: #00ffff; font-weight: 500;">Masuk sekarang</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 255, 255, 0.2);
    border-color: rgba(0, 255, 255, 0.5);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 255, 255, 0.4);
    background: linear-gradient(45deg, #00cccc, #cc00cc);
}

.form-control:focus {
    background: rgba(26, 26, 46, 0.9);
    border-color: #00ffff;
    box-shadow: 0 0 10px rgba(0, 255, 255, 0.3);
    color: #ffffff;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.input-group-text {
    border-color: rgba(0, 255, 255, 0.3);
}

@media (max-width: 768px) {
    .container-fluid {
        padding: 1rem;
    }

    .card {
        margin: 1rem 0;
    }
}
</style>
@endsection
