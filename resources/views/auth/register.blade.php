<x-guest-layout>

    <h4 class="fw-bold mb-1">Buat Akun Baru 🎓</h4>
    <p class="text-muted small mb-4">Daftar gratis dan mulai kelola akademikmu</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}"
                   class="form-control @error('name') is-invalid @enderror"
                   placeholder="Masukkan nama lengkap"
                   required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   class="form-control @error('email') is-invalid @enderror"
                   placeholder="nama@email.com"
                   required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">Password</label>
            <input type="password" id="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimal 8 karakter"
                   required autocomplete="new-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password"
                   required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-auth mb-3">
            <i class="bi bi-person-check me-2"></i> Daftar Sekarang
        </button>

        <div class="divider">atau</div>

        <div class="text-center small text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#667eea;">
                Masuk di sini
            </a>
        </div>
    </form>

</x-guest-layout>
