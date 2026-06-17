@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="fw-bold mb-4"><i class="bi bi-person-circle"></i> Edit Profil</h2>

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> Profil berhasil diperbarui!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('status') === 'password-updated')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> Password berhasil diperbarui!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">

        {{-- Update Profile Information --}}
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">Informasi Profil</h5>
                    <p class="text-muted small mb-0">Perbarui nama, email, dan informasi akademik kamu.</p>
                </div>
                <div class="card-body p-4">

                    <form id="send-verification" method="POST" action="{{ route('verification.send') }}">@csrf</form>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama</label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="mt-2 text-warning small">
                                    Email belum terverifikasi.
                                    <button form="send-verification" class="btn btn-link btn-sm p-0 text-warning">
                                        Kirim ulang verifikasi
                                    </button>
                                </div>
                                @if (session('status') === 'verification-link-sent')
                                    <div class="text-success small mt-1">Link verifikasi baru telah dikirim.</div>
                                @endif
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-semibold">No. HP <span class="text-muted fw-normal">(opsional)</span></label>
                            <input type="tel" id="phone" name="phone"
                                   value="{{ old('phone', $user->profile->phone ?? '') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="08123456789">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-8">
                                <label for="university" class="form-label fw-semibold">Universitas</label>
                                <input type="text" id="university" name="university"
                                       value="{{ old('university', $user->profile->university ?? '') }}"
                                       class="form-control @error('university') is-invalid @enderror"
                                       placeholder="Nama Universitas">
                                @error('university')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="semester" class="form-label fw-semibold">Semester</label>
                                <select id="semester" name="semester"
                                        class="form-select @error('semester') is-invalid @enderror">
                                    <option value="">-- Pilih --</option>
                                    @for($i = 1; $i <= 8; $i++)
                                        <option value="{{ $i }}" {{ old('semester', $user->profile->semester ?? '') == $i ? 'selected' : '' }}>
                                            Semester {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                @error('semester')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="major" class="form-label fw-semibold">Program Studi</label>
                            <input type="text" id="major" name="major"
                                   value="{{ old('major', $user->profile->major ?? '') }}"
                                   class="form-control @error('major') is-invalid @enderror"
                                   placeholder="Teknik Informatika">
                            @error('major')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="bio" class="form-label fw-semibold">Bio <span class="text-muted fw-normal">(opsional)</span></label>
                            <textarea id="bio" name="bio" rows="3"
                                      class="form-control @error('bio') is-invalid @enderror"
                                      placeholder="Ceritakan tentang dirimu...">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Simpan Perubahan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-4">

            {{-- Update Password --}}
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold">Ubah Password</h5>
                    <p class="text-muted small mb-0">Gunakan password yang kuat dan unik.</p>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">Password Saat Ini</label>
                            <input type="password" id="current_password" name="current_password"
                                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-semibold">Password Baru</label>
                            <input type="password" id="new_password" name="password"
                                   class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control"
                                   autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-lock"></i> Simpan Password
                        </button>
                    </form>
                </div>
            </div>

            {{-- Delete Account --}}
            <div class="card border-danger border-opacity-50">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-semibold text-danger">Hapus Akun</h5>
                    <p class="text-muted small mb-0">Semua data akan dihapus permanen.</p>
                </div>
                <div class="card-body p-4">
                    <button type="button" class="btn btn-outline-danger w-100"
                            data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        <i class="bi bi-trash"></i> Hapus Akun Saya
                    </button>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Delete Account Modal --}}
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle"></i> Hapus Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">
                    Setelah akun dihapus, semua data akan hilang secara permanen dan tidak dapat dikembalikan.
                    Masukkan password kamu untuk mengkonfirmasi.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}" id="deleteAccountForm">
                    @csrf
                    @method('DELETE')
                    <div class="mb-3">
                        <label for="delete_password" class="form-label fw-semibold">Password</label>
                        <input type="password" id="delete_password" name="password"
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                               placeholder="Masukkan password kamu">
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="deleteAccountForm" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Hapus Akun Permanen
                </button>
            </div>
        </div>
    </div>
</div>

@if($errors->userDeletion->isNotEmpty())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
        modal.show();
    });
</script>
@endif

@endsection
