@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')

    @php
        $titleValue = old('title', $task->title);
        $descriptionValue = old('description', $task->description);
        $statusValue = old('status', $task->status);

        $titleValue = is_string($titleValue) ? $titleValue : '';
        $descriptionValue = is_string($descriptionValue)
            ? $descriptionValue
            : '';
    @endphp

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

        {{-- Validation error summary --}}
        @if ($errors->any())

            <div class="alert alert-danger" role="alert">

                <h2 class="h6 font-weight-bold">
                    Please correct the following errors:
                </h2>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- Task editing card --}}
        <div class="card task-form-card">

            <div class="card-header bg-white">

                <div class="task-edit-card-heading">

                    <h2 class="task-form-card-title mb-0">
                        Task Details
                    </h2>

                    {{-- Current saved task status --}}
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

                    {{-- Task title --}}
                    <div class="form-group">

                        <label for="title" class="task-form-label">
                            Task Title

                            <span
                                class="text-danger"
                                aria-hidden="true"
                            >*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            @class([
                                'form-control',
                                'is-invalid' => $errors->has('title'),
                            ])
                            value="{{ $titleValue }}"
                            placeholder="Enter a task title"
                            maxlength="255"
                            required
                            aria-describedby="titleHelp titleCharacterCount{{ $errors->has('title') ? ' titleError' : '' }}"
                            @error('title')
                                aria-invalid="true"
                            @enderror
                        >

                        @error('title')
                            <div
                                class="invalid-feedback"
                                id="titleError"
                            >
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="title-help-row">

                            <small
                                class="form-text text-muted"
                                id="titleHelp"
                            >
                                A short, descriptive title for your task.
                            </small>

                            <small
                                class="form-text text-muted"
                                id="titleCharacterCount"
                            >
                                {{ mb_strlen($titleValue) }}/255
                            </small>

                        </div>

                    </div>

                    {{-- Task description --}}
                    <div class="form-group">

                        <label
                            for="description"
                            class="task-form-label"
                        >
                            Description

                            <span class="text-muted font-weight-normal">
                                (optional)
                            </span>
                        </label>

                        <textarea
                            id="description"
                            name="description"
                            @class([
                                'form-control',
                                'is-invalid' => $errors->has('description'),
                            ])
                            rows="5"
                            placeholder="Enter additional details about your task..."
                            aria-describedby="descriptionHelp{{ $errors->has('description') ? ' descriptionError' : '' }}"
                            @error('description')
                                aria-invalid="true"
                            @enderror
                        >{{ $descriptionValue }}</textarea>

                        @error('description')
                            <div
                                class="invalid-feedback"
                                id="descriptionError"
                            >
                                {{ $message }}
                            </div>
                        @enderror

                        <small
                            class="form-text text-muted"
                            id="descriptionHelp"
                        >
                            Provide any additional information
                            about the task.
                        </small>

                    </div>

                    {{-- Task status --}}
                    <div class="form-group">

                        <label for="status" class="task-form-label">
                            Status

                            <span
                                class="text-danger"
                                aria-hidden="true"
                            >*</span>
                        </label>

                        <select
                            id="status"
                            name="status"
                            @class([
                                'custom-select',
                                'is-invalid' => $errors->has('status'),
                            ])
                            required
                            aria-describedby="statusHelp{{ $errors->has('status') ? ' statusError' : '' }}"
                            @error('status')
                                aria-invalid="true"
                            @enderror
                        >

                            <option
                                value=""
                                disabled
                                @selected(!in_array(
                                    $statusValue,
                                    ['pending', 'completed'],
                                    true
                                ))
                            >
                                Select a status
                            </option>

                            <option
                                value="pending"
                                @selected($statusValue === 'pending')
                            >
                                Pending
                            </option>

                            <option
                                value="completed"
                                @selected($statusValue === 'completed')
                            >
                                Completed
                            </option>

                        </select>

                        @error('status')
                            <div
                                class="invalid-feedback"
                                id="statusError"
                            >
                                {{ $message }}
                            </div>
                        @enderror

                        <small
                            class="form-text text-muted"
                            id="statusHelp"
                        >
                            Update the current status of your task.
                        </small>

                    </div>

                    {{-- Read-only task information --}}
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

                {{-- Form actions --}}
                <div class="card-footer bg-white">

                    <div class="task-form-actions">

                        <a
                            href="{{ route('tasks.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="editTaskButton"
                            data-submit-button
                            data-loading-text="Saving..."
                        >
                            Save Changes
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

@endsection
