@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">⭐ {{ $skill->skill_name }}</h2>
        <a href="{{ route('skills.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body p-4">
                    <table class="table">
                        <tr>
                            <th class="text-muted">Nama Skill</th>
                            <td class="fw-semibold">{{ $skill->skill_name }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Level</th>
                            <td>
                                <span class="badge
                                    @if($skill->level === 'Beginner') bg-info
                                    @elseif($skill->level === 'Intermediate') bg-warning text-dark
                                    @elseif($skill->level === 'Advanced') bg-primary
                                    @else bg-success
                                    @endif">
                                    {{ $skill->level }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th class="text-muted">Ditambahkan</th>
                            <td>{{ $skill->created_at->format('d M Y') }}</td>
                        </tr>
                    </table>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('skills.edit', $skill) }}" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('skills.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
