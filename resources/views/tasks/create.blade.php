@extends('layouts.app')

@section('title', 'Create Task')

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
                Create Task
            </h1>

            <p class="text-muted mb-0">
                Add a new task to your workspace.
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

        {{-- Task creation card --}}
        <div class="card task-form-card">

            <div class="card-header bg-white">

                <h2 class="task-form-card-title">
                    Task Details
                </h2>

                <p class="text-muted small mb-0">
                    Fields marked with an asterisk are required.
                </p>

            </div>

            <form
                method="POST"
                action="{{ route('tasks.store') }}"
                id="createTaskForm"
                data-task-form
            >

                @csrf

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
                            value="{{ old('title') }}"
                            placeholder="Enter a task title"
                            maxlength="255"
                            required
                            aria-describedby="titleHelp titleCharacterCount @error('title') titleError @enderror"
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
                                0/255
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
                            aria-describedby="descriptionHelp @error('description') descriptionError @enderror"
                            @error('description')
                                aria-invalid="true"
                            @enderror
                        >{{ old('description') }}</textarea>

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
                    <div class="form-group mb-0">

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
                            aria-describedby="statusHelp @error('status') statusError @enderror"
                            @error('status')
                                aria-invalid="true"
                            @enderror
                        >

                            <option
                                value="pending"
                                @selected(old('status', 'pending') === 'pending')
                            >
                                Pending
                            </option>

                            <option
                                value="completed"
                                @selected(old('status') === 'completed')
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
                            Select the initial status of your task.
                        </small>

                    </div>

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
                            id="createTaskButton"
                            data-submit-button
                            data-loading-text="Creating..."
                        >
                            Create Task
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

@endsection
