@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="bi bi-calendar-week"></i> Jadwal Kuliah</h2>
        <a href="{{ route('schedules.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($schedules->isEmpty())
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="bi bi-calendar-x text-muted" style="font-size:3rem;"></i>
                <h5 class="mt-3 text-muted">Belum ada jadwal</h5>
                <a href="{{ route('schedules.create') }}" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-lg"></i> Tambah Jadwal
                </a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th width="40">#</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Ruangan</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $schedule)
                            <tr>
                                <td class="text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $schedule->course_name }}</td>
                                <td>{{ $schedule->lecturer }}</td>
                                <td class="text-capitalize">{{ $schedule->day }}</td>
                                <td>
                                    <i class="bi bi-clock text-muted"></i>
                                    {{ $schedule->start_time }} – {{ $schedule->end_time }}
                                </td>
                                <td>{{ $schedule->room }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('schedules.show', $schedule) }}"
                                           class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('schedules.edit', $schedule) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('schedules.destroy', $schedule) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Hapus jadwal ini?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
