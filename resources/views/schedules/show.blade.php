@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-calendar-event"></i> Detail Jadwal</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header bg-white">
                    <h4 class="mb-0 fw-bold">{{ $schedule->course_name }}</h4>
                </div>
                <div class="card-body">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <td class="text-muted fw-semibold" style="width:140px;">Dosen</td>
                            <td>{{ $schedule->lecturer }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Hari</td>
                            <td class="text-capitalize">{{ $schedule->day }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Jam</td>
                            <td>{{ $schedule->start_time }} – {{ $schedule->end_time }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Ruangan</td>
                            <td>{{ $schedule->room }}</td>
                        </tr>
                    </table>
                </div>
                <div class="card-footer bg-transparent d-flex gap-2">
                    <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    <form action="{{ route('schedules.destroy', $schedule) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Hapus jadwal ini?')">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
