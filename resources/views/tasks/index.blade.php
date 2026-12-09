@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Dashboard heading --}}
    <div class="dashboard-heading mb-4">

        <h1 class="dashboard-title">
            My Tasks
        </h1>

        <p class="text-muted mb-0">
            Manage and organize your daily tasks.
        </p>

    </div>

    {{-- Success notification --}}
    @if (session('success'))
        <div
            class="alert alert-success alert-dismissible fade show"
            role="alert"
        >
            {{ session('success') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Close"
            >
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Dashboard statistics --}}
    @include('tasks.partials.statistics')

    {{-- Task list --}}
    <section
        class="card task-list-card"
        aria-labelledby="task-list-heading"
    >

        <div class="card-header bg-white task-list-header">

            <div class="d-flex flex-wrap align-items-center
                        justify-content-between">

                <div>
                    <h2
                        class="task-list-title mb-1"
                        id="task-list-heading"
                    >
                        Task List
                    </h2>

                    <small class="text-muted">
                        {{ $tasks->count() }}
                        {{ Str::plural('task', $tasks->count()) }}
                    </small>
                </div>

                <a
                    href="{{ route('tasks.create') }}"
                    class="btn btn-primary"
                >
                    <span aria-hidden="true">+</span>
                    Create Task
                </a>

            </div>

        </div>

        @if ($tasks->isNotEmpty())

            {{-- Responsive task table --}}
            <div class="table-responsive">

                <table class="table table-hover task-table mb-0">

                    <caption class="sr-only">
                        List of tasks with creation dates,
                        statuses and available actions.
                    </caption>

                    <thead>
                        <tr>
                            <th scope="col">Task</th>
                            <th scope="col">Created</th>
                            <th scope="col">Status</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($tasks as $task)

                            <tr
                                class="task-row"
                                data-task-id="{{ $task->id }}"
                            >

                                {{-- Task details --}}
                                <td class="task-details">

                                    <div class="task-title">
                                        {{ $task->title }}
                                    </div>

                                    <div class="task-description">

                                        @if (filled($task->description))
                                            {{ $task->description }}
                                        @else
                                            <span class="font-italic">
                                                No description
                                            </span>
                                        @endif

                                    </div>

                                </td>

                                {{-- Creation date --}}
                                <td class="task-date">

                                    <time datetime="{{ $task->created_at->toDateString() }}">
                                        {{ $task->created_at->format('M d, Y') }}
                                    </time>

                                </td>

                                {{-- Task status --}}
                                <td>

                                    @if ($task->status === \App\Models\Task::STATUS_COMPLETED)

                                        <span class="task-status status-completed">
                                            Completed
                                        </span>

                                    @else

                                        <span class="task-status status-pending">
                                            Pending
                                        </span>

                                    @endif

                                </td>

                                {{-- Task actions --}}
                                <td>

                                    <div class="task-actions">

                                        <a
                                            href="{{ route('tasks.edit', $task) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            aria-label="Edit {{ $task->title }}"
                                        >
                                            Edit
                                        </a>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-toggle="modal"
                                            data-target="#deleteTaskModal"
                                            data-task-title="{{ $task->title }}"
                                            data-delete-url="{{ route('tasks.destroy', $task) }}"
                                            aria-label="Delete {{ $task->title }}"
                                        >
                                            Delete
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- Task list footer --}}
            <div class="card-footer bg-white">

                <small class="text-muted">
                    Showing all {{ $tasks->count() }}
                    {{ Str::plural('task', $tasks->count()) }}
                </small>

            </div>

        @else

            {{-- Empty state --}}
            <div class="dashboard-empty-state text-center">

                <img
                    src="{{ asset('images/logo.svg') }}"
                    alt=""
                    class="empty-state-icon"
                    width="64"
                    height="64"
                >

                <h3 class="empty-state-title">
                    No tasks found.
                </h3>

                <p class="text-muted">
                    Create your first task to start
                    organizing your work.
                </p>

                <a
                    href="{{ route('tasks.create') }}"
                    class="btn btn-primary"
                >
                    Create Your First Task
                </a>

            </div>

        @endif

    </section>

    {{-- Shared deletion confirmation modal --}}
    @include('tasks.partials.delete-modal')

@endsection
