@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Daftar Project</h3>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">
            + Tambah Project
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th>Project</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Problem?</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($projects as $p)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="fw-semibold"><a href="{{ route('projects.show', $p) }}">{{ $p->name }}</a>
                                </td>

                                <td>{{ \Carbon\Carbon::parse($p->start_date)->translatedFormat('d F Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->end_date)->translatedFormat('d F Y') }}</td>

                                <td>
                                    @if ($p->status == 1)
                                        <span class="badge bg-secondary">Planning</span>
                                    @elseif($p->status == 2)
                                        <span class="badge bg-info">Progress</span>
                                    @else
                                        <span class="badge bg-success">Done</span>
                                    @endif
                                </td>

                                <td style="width:160px;">
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar
                                @if ($p->progress >= 80) bg-success
                                @elseif($p->progress >= 50) bg-warning
                                @else bg-danger @endif"
                                            role="progressbar" style="width: {{ $p->progress }}%">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $p->progress }}%</small>
                                </td>

                                <td>
                                    @if ($p->is_problem)
                                        <span class="badge bg-danger">Bermasalah</span>
                                    @elseif($p->has_overdue)
                                        <span class="badge bg-warning text-dark">Overdue</span>
                                    @else
                                        <span class="badge bg-success">OK</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('projects.edit', $p) }}"
                                        class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('projects.destroy', $p) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
@endsection
