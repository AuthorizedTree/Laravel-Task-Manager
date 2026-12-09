@props([
    'task' => null,
])

<x-form.input
    name="title"
    label="Task Title"
    :value="$task?->title ?? ''"
    placeholder="Enter a task title"
    help="A short, descriptive title for your task."
    :maxlength="255"
    :required="true"
    :show-counter="true"
/>

<x-form.textarea
    name="description"
    label="Description"
    :value="$task?->description ?? ''"
    placeholder="Enter additional details about your task..."
    help="Provide any additional information about the task."
    :rows="5"
/>

<x-form.select
    name="status"
    label="Status"
    :value="$task?->status ?? \App\Models\Task::STATUS_PENDING"
    :options="[
        \App\Models\Task::STATUS_PENDING => 'Pending',
        \App\Models\Task::STATUS_COMPLETED => 'Completed',
    ]"
    placeholder="Select a status"
    :help="$task
        ? 'Update the current status of your task.'
        : 'Select the initial status of your task.'"
    :required="true"
    :group-class="$task ? '' : 'mb-0'"
/>
