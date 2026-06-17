@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Jadwal</h2>
        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <form action="{{ route('schedules.update', $schedule) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="course_name" class="form-label fw-semibold">Nama Mata Kuliah</label>
                            <input type="text" name="course_name" id="course_name"
                                   value="{{ old('course_name', $schedule->course_name) }}"
                                   class="form-control @error('course_name') is-invalid @enderror"
                                   required>
                            @error('course_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="lecturer" class="form-label fw-semibold">Nama Dosen</label>
                            <input type="text" name="lecturer" id="lecturer"
                                   value="{{ old('lecturer', $schedule->lecturer) }}"
                                   class="form-control @error('lecturer') is-invalid @enderror"
                                   required>
                            @error('lecturer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="day" class="form-label fw-semibold">Hari</label>
                            <select name="day" id="day"
                                    class="form-select @error('day') is-invalid @enderror"
                                    required>
                                @foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $d)
                                    <option value="{{ $d }}" {{ old('day', $schedule->day) === $d ? 'selected' : '' }}>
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
                                       value="{{ old('start_time', $schedule->start_time) }}"
                                       class="form-control @error('start_time') is-invalid @enderror"
                                       required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label for="end_time" class="form-label fw-semibold">Jam Selesai</label>
                                <input type="time" name="end_time" id="end_time"
                                       value="{{ old('end_time', $schedule->end_time) }}"
                                       class="form-control @error('end_time') is-invalid @enderror"
                                       required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="room" class="form-label fw-semibold">Ruangan</label>
                            <input type="text" name="room" id="room"
                                   value="{{ old('room', $schedule->room) }}"
                                   class="form-control @error('room') is-invalid @enderror"
                                   required>
                            @error('room')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Perbarui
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
