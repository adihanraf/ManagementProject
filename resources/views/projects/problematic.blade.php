@extends('layouts.app')

@section('content')
    <h3 class="fw-bold mb-4 text-danger">Project Bermasalah</h3>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Project</th>
                            <th>Progress</th>
                            <th>Status</th>
                            <th>Problem</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($projects as $p)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $p->name }}</td>

                                <td>{{ $p->progress }}%</td>

                                <td>
                                    @if ($p->status == 1)
                                        <span class="badge bg-secondary">Planning</span>
                                    @elseif($p->status == 2)
                                        <span class="badge bg-info">Progress</span>
                                    @else
                                        <span class="badge bg-success">Done</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge bg-danger">Bermasalah</span>
                                </td>

                                <td>
                                    <a href="{{ route('projects.show', $p) }}"
                                        class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada project bermasalah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
@endsection
