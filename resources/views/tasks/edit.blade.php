<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <h1>Edit Task</h1>

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Task Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $task->title) }}"
                maxlength="255"
                required
            >
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description">{{ old('description', $task->description) }}</textarea>
        </div>

        <div>
            <label for="status">Status</label>

            <select id="status" name="status" required>
                <option value="pending"
                    @selected(old('status', $task->status) === 'pending')>
                    Pending
                </option>

                <option value="completed"
                    @selected(old('status', $task->status) === 'completed')>
                    Completed
                </option>
            </select>
        </div>

        <button type="submit">Update Task</button>
    </form>

    <a href="{{ route('tasks.index') }}">Cancel</a>

</body>
</html>
