@extends('layouts.app')

@section('content')
    <h1>{{ $project->name }}</h1>
    <p>
        <strong>Start:</strong> {{ $project->start_date }} |
        <strong>End:</strong> {{ $project->end_date }} |
        <strong>Status:</strong>
        @if ($project->status == 1)
            Planning
        @elseif($project->status == 2)
            On Progress
        @else
            Done
        @endif
    </p>

    <h4>Statistics</h4>
    <ul>
        <li>Total tasks: {{ $project->tasks->count() }}</li>
        <li>Progress: {{ $project->progress }}%</li>
        <li>Overdue tasks: {{ $project->has_overdue ? 'Yes' : 'No' }}</li>
    </ul>

    <h4>Rekap per status</h4>
    <ul>
        <li>Todo: {{ $statusCounts[1] ?? 0 }}</li>
        <li>Doing: {{ $statusCounts[2] ?? 0 }}</li>
        <li>Review: {{ $statusCounts[3] ?? 0 }}</li>
        <li>Done: {{ $statusCounts[4] ?? 0 }}</li>
    </ul>

    <h4>Tasks</h4>
    <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary mb-2">Create Task for
        this Project</a>

    <table class="table table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Priority</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($project->tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>
                        @if ($task->priority == 1)
                            Low
                        @elseif($task->priority == 2)
                            Medium
                        @else
                            High
                        @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($task->deadline)->translatedFormat('d F Y') }}</td>
                    <td>
                        @if ($task->status == 1)
                            Todo
                        @elseif($task->status == 2)
                            Doing
                        @elseif($task->status == 3)
                            Review
                        @else
                            Done
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-secondary">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Done per month</h4>
    <ul>
        @foreach ($donePerMonth as $row)
            <li>{{ \Carbon\Carbon::createFromFormat('Y-m', $row->ym)->format('F Y') }}: {{ $row->total }}</li>
        @endforeach
    </ul>
@endsection
