@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

    <div class="task-form-wrapper">

        {{-- Back navigation --}}
        <div class="mb-3">

            <a
                href="{{ route('tasks.index') }}"
                class="back-to-dashboard"
            >
                <span aria-hidden="true">&larr;</span>
                Back to Dashboard
            </a>

        </div>

        {{-- Page heading --}}
        <div class="task-form-heading mb-4">

            <h1 class="task-form-title">
                Edit Task
            </h1>

            <p class="text-muted mb-0">
                Update the details of your existing task.
            </p>

        </div>

        {{-- Reusable validation error summary --}}
        <x-form.error-summary />

        {{-- Task editing card --}}
        <div class="card task-form-card">

            <div class="card-header bg-white">

                <div class="task-edit-card-heading">

                    <h2 class="task-form-card-title mb-0">
                        Task Details
                    </h2>

                    <span
                        id="currentTaskStatus"
                        @class([
                            'task-status',
                            'status-completed' =>
                                $task->status === \App\Models\Task::STATUS_COMPLETED,
                            'status-pending' =>
                                $task->status === \App\Models\Task::STATUS_PENDING,
                        ])
                    >
                        {{ ucfirst($task->status) }}
                    </span>

                </div>

                <p class="text-muted small mt-2 mb-0">
                    Fields marked with an asterisk are required.
                </p>

            </div>

            <form
                method="POST"
                action="{{ route('tasks.update', $task) }}"
                id="editTaskForm"
                data-task-form
            >

                @csrf
                @method('PUT')

                <div class="card-body">

                    {{-- Reusable task form fields --}}
                    <x-task.fields :task="$task" />

                    {{-- Editing-specific task information --}}
                    <section
                        class="task-edit-metadata"
                        aria-labelledby="task-information-heading"
                    >

                        <h3
                            class="task-metadata-heading"
                            id="task-information-heading"
                        >
                            Task Information
                        </h3>

                        <div class="row">

                            <div class="col-12 col-sm-6 mb-3 mb-sm-0">

                                <div class="task-metadata-label">
                                    Created
                                </div>

                                <time
                                    id="taskCreatedAt"
                                    class="task-metadata-value"
                                    datetime="{{ $task->created_at->toIso8601String() }}"
                                >
                                    {{ $task->created_at->format('M d, Y g:i A') }}
                                </time>

                            </div>

                            <div class="col-12 col-sm-6">

                                <div class="task-metadata-label">
                                    Last updated
                                </div>

                                <time
                                    id="taskUpdatedAt"
                                    class="task-metadata-value"
                                    datetime="{{ $task->updated_at->toIso8601String() }}"
                                >
                                    {{ $task->updated_at->format('M d, Y g:i A') }}
                                </time>

                            </div>

                        </div>

                    </section>

                </div>

                <div class="card-footer bg-white">

                    {{-- Reusable form actions --}}
                    <x-form.actions
                        :cancel-url="route('tasks.index')"
                        submit-id="editTaskButton"
                        submit-label="Save Changes"
                        loading-text="Saving..."
                    />

                </div>

            </form>

        </div>

    </div>

@endsection
