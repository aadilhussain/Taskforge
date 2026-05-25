@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow border-0">

            <div class="card-body">

                <h2 class="mb-4 fw-bold">
                    Edit Task
                </h2>

                <form
                    method="POST"
                    action="{{ route('tasks.update', $task) }}"
                >

                    @csrf
                    @method('PATCH')

                    <div class="mb-3">

                        <label class="form-label">
                            Title
                        </label>

                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            value="{{ old('title', $task->title) }}"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                        >{{ old('description', $task->description) }}</textarea>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-select"
                        >

                            <option
                                value="pending"
                                @selected($task->status == 'pending')
                            >
                                Pending
                            </option>

                            <option
                                value="in_progress"
                                @selected($task->status == 'in_progress')
                            >
                                In Progress
                            </option>

                            <option
                                value="completed"
                                @selected($task->status == 'completed')
                            >
                                Completed
                            </option>

                        </select>

                    </div>

                    <button class="btn btn-primary">

                        Update Task

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection