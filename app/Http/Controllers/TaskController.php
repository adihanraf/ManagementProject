<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $projects = Project::orderBy('name')->get();

        $tasks = Task::with('project')
            ->when($request->project_id, function ($query) use ($request) {
                $query->where('project_id', $request->project_id);
            })
            ->orderBy('deadline')
            ->paginate(10)
            ->withQueryString();

        return view('tasks.index', compact('tasks', 'projects'));
    }

    public function create(Request $request)
    {
        $projects = Project::all();
        $projectId = $request->query('project_id');
        return view('tasks.create', compact('projects','projectId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:1,2,3',
            'deadline' => 'nullable|date',
            'status' => 'required|in:1,2,3,4',
        ]);

        Task::create($data);
        return redirect()->route('tasks.index')->with('success','Task created.');
    }

    public function show(Task $task)
    {
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $projects = Project::all();
        return view('tasks.edit', compact('task','projects'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:1,2,3',
            'deadline' => 'nullable|date',
            'status' => 'required|in:1,2,3,4',
        ]);

        $task->update($data);
        return redirect()->route('tasks.index')->with('success','Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success','Task deleted.');
    }
}
