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

        {{-- Reusable validation error summary --}}
        <x-form.error-summary />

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

                    {{-- Reusable task form fields --}}
                    <x-task.fields />

                </div>

                <div class="card-footer bg-white">

                    {{-- Reusable form actions --}}
                    <x-form.actions
                        :cancel-url="route('tasks.index')"
                        submit-id="createTaskButton"
                        submit-label="Create Task"
                        loading-text="Creating..."
                    />

                </div>

            </form>

        </div>

    </div>

@endsection
