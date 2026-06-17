@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-pencil-square"></i> Edit Jadwal</h2>
        <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @php
        $jamKuliah = [
            1  => ['07:30', '08:30'],
            2  => ['08:30', '09:30'],
            3  => ['09:30', '10:30'],
            4  => ['10:30', '11:30'],
            5  => ['11:30', '12:30'],
            6  => ['12:30', '13:30'],
            7  => ['13:30', '14:30'],
            8  => ['14:30', '15:30'],
            9  => ['15:30', '16:30'],
            10 => ['16:30', '17:30'],
            11 => ['17:30', '18:30'],
            12 => ['18:30', '19:30'],
            13 => ['19:30', '20:30'],
            14 => ['20:30', '21:30'],
        ];
    @endphp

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
                                    class="form-select @error('day') is-invalid @enderror" required>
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

                        {{-- Jam picker --}}
                        <div class="mb-3">
                            <label for="jam_picker" class="form-label fw-semibold">
                                Jam Kuliah
                                <span class="text-muted fw-normal small">(pilih dari daftar atau ubah manual)</span>
                            </label>
                            <select id="jam_picker" class="form-select mb-2"
                                    onchange="applyJam(this.value)">
                                <option value="">-- Pilih Jam Kuliah --</option>
                                @foreach($jamKuliah as $ke => $jam)
                                    @php
                                        $currentStart = old('start_time', $schedule->start_time);
                                        $selected = ($currentStart === $jam[0]) ? 'selected' : '';
                                    @endphp
                                    <option value="{{ $jam[0] }}|{{ $jam[1] }}" {{ $selected }}>
                                        Jam ke-{{ $ke }} &nbsp; {{ $jam[0] }} – {{ $jam[1] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label for="start_time" class="form-label fw-semibold">Jam Mulai</label>
                                <input type="time" name="start_time" id="start_time"
                                       value="{{ old('start_time', $schedule->start_time) }}"
                                       class="form-control @error('start_time') is-invalid @enderror" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-6">
                                <label for="end_time" class="form-label fw-semibold">Jam Selesai</label>
                                <input type="time" name="end_time" id="end_time"
                                       value="{{ old('end_time', $schedule->end_time) }}"
                                       class="form-control @error('end_time') is-invalid @enderror" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="room" class="form-label fw-semibold">Ruangan</label>
                            <input type="text" name="room" id="room"
                                   value="{{ old('room', $schedule->room) }}"
                                   class="form-control @error('room') is-invalid @enderror" required>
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

<script>
function applyJam(value) {
    if (!value) return;
    const [start, end] = value.split('|');
    document.getElementById('start_time').value = start;
    document.getElementById('end_time').value   = end;
}
</script>
@endsection
