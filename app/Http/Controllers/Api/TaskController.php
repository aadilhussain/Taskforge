<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = auth()->user()
            ->tasks()
            ->latest()
            ->get();

        return TaskResource::collection($tasks);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([

            'title' => 'required',

            'description' => 'nullable',

            'status' => 'required'

        ]);

        $task = auth()->user()
            ->tasks()
            ->create($validated);

        return new TaskResource($task);
    }
}