<?php

namespace App\Http\Controllers;
use App\Policies;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Events\TaskCreated;
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $tasks = auth()->user()
        ->tasks()
        ->latest()
        ->get();

    return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
        // 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => 'required|min:3|max:255',

            'description' => 'nullable',

            'status' => 'required|in:pending,in_progress,completed',

        ]);

        auth()->user()->tasks()->create($validated);
        $task = $request->title;
        event(new TaskCreated($task));

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        return view('tasks.edit', compact('task'));
        // 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([

            'title' => 'required|min:3|max:255',

            'description' => 'nullable',

            'status' => 'required|in:pending,in_progress,completed',

        ]);
        $this->authorize('update', $task);
        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully!');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }
}
