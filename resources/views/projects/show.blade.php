@extends('layouts.app')

@section('content')
    <div class="row g-3">

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h4 class="fw-bold">{{ $project->name }}</h4>
                    <p class="text-muted">{{ $project->description ?? '-' }}</p>

                    <hr>

                    <p><strong>Start:</strong> {{ \Carbon\Carbon::parse($project->start_date)->translatedFormat('d F Y') }}
                    </p>
                    <p><strong>End:</strong> {{ \Carbon\Carbon::parse($project->end_date)->translatedFormat('d F Y') }}</p>

                    <p>
                        <strong>Status:</strong>
                        @if ($project->status == 1)
                            <span class="badge bg-secondary">Planning</span>
                        @elseif($project->status == 2)
                            <span class="badge bg-info">Progress</span>
                        @else
                            <span class="badge bg-success">Done</span>
                        @endif
                    </p>

                    <p><strong>Progress:</strong></p>
                    <div class="progress mb-2" style="height: 10px;">
                        <div class="progress-bar
                        @if ($project->progress >= 80) bg-success
                        @elseif($project->progress >= 50) bg-warning
                        @else bg-danger @endif"
                            style="width: {{ $project->progress }}%">
                        </div>
                    </div>
                    <small class="text-muted">{{ $project->progress }}%</small>

                    <hr>

                    <a href="{{ route('projects.edit', $project) }}" class="btn btn-primary w-100">Edit Project</a>

                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Daftar Task</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Task</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($project->tasks as $t)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $t->title }}</td>

                                        <td>{{ \Carbon\Carbon::parse($t->deadline)->translatedFormat('d F Y') }}</td>

                                        <td>
                                            @if ($t->status == 1)
                                                <span class="badge bg-secondary">Todo</span>
                                            @elseif($t->status == 2)
                                                <span class="badge bg-primary">Doing</span>
                                            @elseif($t->status == 3)
                                                <span class="badge bg-warning text-dark">Review</span>
                                            @else
                                                <span class="badge bg-success">Done</span>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection
