@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-calendar-plus"></i> Tambah Jadwal</h2>
        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('schedules.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="course_name" class="form-label fw-semibold">Mata Kuliah</label>
                            <input type="text" name="course_name" id="course_name"
                                   value="{{ old('course_name') }}"
                                   class="form-control @error('course_name') is-invalid @enderror"
                                   placeholder="Contoh: Pemrograman Web" required>
                            @error('course_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="lecturer" class="form-label fw-semibold">Dosen</label>
                            <input type="text" name="lecturer" id="lecturer"
                                   value="{{ old('lecturer') }}"
                                   class="form-control @error('lecturer') is-invalid @enderror"
                                   placeholder="Nama dosen pengampu" required>
                            @error('lecturer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="day" class="form-label fw-semibold">Hari</label>
                            <select name="day" id="day"
                                    class="form-select @error('day') is-invalid @enderror" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $d)
                                    <option value="{{ $d }}" {{ old('day') === $d ? 'selected' : '' }}>
                                        {{ ucfirst($d) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('day')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label for="start_time" class="form-label fw-semibold">Jam Mulai</label>
                                <input type="time" name="start_time" id="start_time"
                                       value="{{ old('start_time') }}"
                                       class="form-control @error('start_time') is-invalid @enderror" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label for="end_time" class="form-label fw-semibold">Jam Selesai</label>
                                <input type="time" name="end_time" id="end_time"
                                       value="{{ old('end_time') }}"
                                       class="form-control @error('end_time') is-invalid @enderror" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="room" class="form-label fw-semibold">Ruangan</label>
                            <input type="text" name="room" id="room"
                                   value="{{ old('room') }}"
                                   class="form-control @error('room') is-invalid @enderror"
                                   placeholder="Contoh: Lab 301" required>
                            @error('room')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Simpan
                            </button>
                            <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
