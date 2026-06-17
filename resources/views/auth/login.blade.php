<x-guest-layout>

    <h4 class="fw-bold mb-1">Selamat Datang Kembali 👋</h4>
    <p class="text-muted small mb-4">Masuk ke akun StudentHub AI kamu</p>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="alert alert-success py-2 small mb-3">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@email.com"
                   required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="password" class="form-label fw-semibold small mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-decoration-none small" style="color:#667eea;">
                        Lupa password?
                    </a>
                @endif
            </div>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="••••••••"
                   required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
                <label class="form-check-label small text-muted" for="remember_me">
                    Ingat saya
                </label>
            </div>
        </div>

        <button type="submit" class="btn btn-auth mb-3">
            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
        </button>

        <div class="divider">atau</div>

        <div class="text-center small text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color:#667eea;">
                Daftar sekarang
            </a>
        </div>
    </form>

</x-guest-layout>
