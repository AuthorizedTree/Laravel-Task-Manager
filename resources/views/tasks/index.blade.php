<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-4">
        <div class="alert alert-success" role="alert">
            Bootstrap 4 CSS is working correctly!
        </div>

        <button type="button" class="btn btn-primary">
            Primary Button
        </button>

        <button type="button" class="btn btn-success">
            Success Button
        </button>

        <button type="button" class="btn btn-danger">
            Danger Button
        </button>
    </div>

    <h1>Task Manager</h1>

    @if (session('success'))
        <p role="status">
            {{ session('success') }}
        </p>
    @endif

    <p>Total tasks: {{ $tasks->count() }}</p>

    <a href="{{ route('tasks.create') }}">
        Create Task
    </a>

    <hr>

    @forelse ($tasks as $task)
        <article>
            <h2>{{ $task->title }}</h2>

            <p>
                {{ $task->description ?? 'No description' }}
            </p>

            <p>Status: {{ ucfirst($task->status) }}</p>

            <p>
                Created: {{ $task->created_at->format('M d, Y') }}
            </p>

            <a href="{{ route('tasks.edit', $task) }}">
                Edit Task
            </a>
        </article>

        <hr>
    @empty
        <p>No tasks found.</p>
    @endforelse
    
    <div class="container my-4">

        <button
            type="button"
            class="btn btn-primary"
            data-toggle="modal"
            data-target="#bootstrapTestModal"
        >
            Test Bootstrap Modal
        </button>

        <div
            class="modal fade"
            id="bootstrapTestModal"
            tabindex="-1"
            role="dialog"
            aria-labelledby="bootstrapTestModalLabel"
            aria-hidden="true"
        >
            <div class="modal-dialog" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5
                            class="modal-title"
                            id="bootstrapTestModalLabel"
                        >
                            Bootstrap Test
                        </h5>

                        <button
                            type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Close"
                        >
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        Bootstrap 4 JavaScript is working correctly.
                    </div>

                    <div class="modal-footer">
                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal"
                        >
                            Close
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </div>


</body>
</html>
