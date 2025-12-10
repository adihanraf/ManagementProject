@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Edit Task</h4>

            <form action="{{ route('tasks.update', $task) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Task</label>
                        <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Project</label>
                        <select name="project_id" class="form-select">
                            @foreach ($projects as $p)
                                <option value="{{ $p->id }}" @selected($task->project_id == $p->id)>
                                    {{ $p->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Priority</label>
                        <select name="priority" class="form-select">
                            <option value="1" @selected($task->priority == 1)>Low</option>
                            <option value="2" @selected($task->priority == 2)>Medium</option>
                            <option value="3" @selected($task->priority == 3)>High</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Deadline</label>
                        <input type="date" class="form-control" name="deadline" value="{{ $task->deadline }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" @selected($task->status == 1)>Todo</option>
                            <option value="2" @selected($task->status == 2)>Doing</option>
                            <option value="3" @selected($task->status == 3)>Review</option>
                            <option value="4" @selected($task->status == 4)>Done</option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button class="btn btn-primary px-4">Update</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </div>

            </form>

        </div>
    </div>
@endsection
