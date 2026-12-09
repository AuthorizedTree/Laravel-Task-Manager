import $ from 'jquery';

$(function () {
    const modal = $('#deleteTaskModal');

    // Do nothing on pages without a deletion modal.
    if (modal.length === 0) {
        return;
    }

    const form = $('#deleteTaskForm');
    const taskName = $('#deleteTaskName');
    const confirmButton = $('#confirmDeleteTask');

    // Populate the modal before it becomes visible.
    modal.on('show.bs.modal', function (event) {
        const trigger = $(event.relatedTarget);

        const title = trigger.attr('data-task-title');
        const deleteUrl = trigger.attr('data-delete-url');

        if (!deleteUrl || typeof title !== 'string') {
            event.preventDefault();
            return;
        }

        taskName.text(title);
        form.attr('action', deleteUrl);

        confirmButton.prop('disabled', false);
    });

    // Prevent submission when no task has been selected.
    form.on('submit', function (event) {
        if (!form.attr('action')) {
            event.preventDefault();
            return;
        }

        // Prevent repeated confirmation clicks.
        confirmButton.prop('disabled', true);
    });

    // Reset the modal after it closes.
    modal.on('hidden.bs.modal', function () {
        taskName.text('');
        form.removeAttr('action');

        confirmButton.prop('disabled', true);
    });
});
