<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
</head>
<body>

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

</body>
</html>
