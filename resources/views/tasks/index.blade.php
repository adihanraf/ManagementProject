@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">Daftar Task</h3>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Tambah Task</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">

                        <form method="GET" action="{{ route('tasks.index') }}">
                            <div class="row g-2 align-items-end">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Filter Berdasarkan Project</label>
                                    <select name="project_id" class="form-select" onchange="this.form.submit()">
                                        <option value="">-- Semua Project --</option>

                                        @foreach ($projects as $p)
                                            <option value="{{ $p->id }}"
                                                {{ request('project_id') == $p->id ? 'selected' : '' }}>
                                                {{ $p->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <button class="btn btn-secondary w-100">Filter</button>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>

                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Task</th>
                            <th>Project</th>
                            <th>Priority</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tasks as $t)
                            <tr>
                                <td>{{ $tasks->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $t->title }}</td>
                                <td>{{ $t->project->name }}</td>

                                <td>
                                    @if ($t->priority == 1)
                                        <span class="badge bg-secondary">Low</span>
                                    @elseif($t->priority == 2)
                                        <span class="badge bg-info">Medium</span>
                                    @else
                                        <span class="badge bg-danger">High</span>
                                    @endif
                                </td>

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

                                <td class="text-center">
                                    <a href="{{ route('tasks.edit', $t) }}"
                                        class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('tasks.destroy', $t) }}" method="POST" class="d-inline"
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

            <div class="px-3 py-2">
                {{ $tasks->links() }}
            </div>

        </div>
    </div>
@endsection
