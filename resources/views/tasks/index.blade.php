@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="fw-bold">
        My Tasks
    </h2>

    <a href="{{ route('tasks.create') }}"
       class="btn btn-primary">

        + Create Task

    </a>

</div>

<div class="row">

@forelse($tasks as $task)

    <div class="col-md-4 mb-4">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body">

                <h4 class="fw-bold">
                    {{ $task->title }}
                </h4>

                <p class="text-muted">
                    {{ $task->description }}
                </p>

                <span class="badge bg-success">
                    {{ $task->status_label }}
                </span>

            </div>
            <div class="mt-3 d-flex gap-2">

    <a href="{{ route('tasks.edit', $task) }}"
       class="btn btn-warning btn-sm">

        Edit

    </a>

    <form
        action="{{ route('tasks.destroy', $task) }}"
        method="POST"
    >

        @csrf
        @method('DELETE')

        <button class="btn btn-danger btn-sm">

            Delete

        </button>

    </form>

</div>

        </div>

    </div>

@empty

    <div class="col-12">

        <div class="alert alert-info">

            No tasks yet.

        </div>

    </div>

@endforelse

</div>

@endsection