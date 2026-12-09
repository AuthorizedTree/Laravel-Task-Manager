<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskEditFormTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTask(array $attributes = []): Task
    {
        return Task::create(array_merge([
            'title' => 'Original task title',
            'description' => 'Original task description',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ], $attributes));
    }

    public function test_editing_page_displays_styled_form(): void
    {
        $task = $this->createSampleTask();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertViewIs('tasks.edit')
            ->assertSeeText('Task Details')
            ->assertSeeText('Save Changes')
            ->assertSee('class="card task-form-card"', false)
            ->assertSee('id="editTaskForm"', false);
    }

    public function test_editing_form_uses_correct_action_and_method(): void
    {
        $task = $this->createSampleTask();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('method="POST"', false)
            ->assertSee(
                'action="'.route('tasks.update', $task).'"',
                false
            )
            ->assertSee('name="_token"', false)
            ->assertSee('name="_method" value="PUT"', false);
    }

    public function test_editing_form_prepopulates_existing_task_information(): void
    {
        $task = $this->createSampleTask([
            'title' => 'Existing task title',
            'description' => 'Existing task description',
        ]);

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('value="Existing task title"', false)
            ->assertSeeText('Existing task description')
            ->assertSee('maxlength="255"', false)
            ->assertSee('id="titleCharacterCount"', false)
            ->assertSeeText(
                mb_strlen($task->title).'/255'
            );
    }

    public function test_editing_form_displays_correct_saved_status(): void
    {
        $pendingTask = $this->createSampleTask();

        $completedTask = $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
            'position' => 2,
        ]);

        $pendingResponse = $this->get(
            route('tasks.edit', $pendingTask)
        );

        $pendingResponse->assertOk()
            ->assertSee(
                'class="task-status status-pending"',
                false
            );

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="pending"[^>]*\bselected\b[^>]*>/s',
            $pendingResponse->getContent()
        );

        $completedResponse = $this->get(
            route('tasks.edit', $completedTask)
        );

        $completedResponse->assertOk()
            ->assertSee(
                'class="task-status status-completed"',
                false
            );

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="completed"[^>]*\bselected\b[^>]*>/s',
            $completedResponse->getContent()
        );
    }

    public function test_editing_form_displays_task_timestamps(): void
    {
        $task = $this->createSampleTask();

        $task->created_at = '2026-01-15 10:30:00';
        $task->updated_at = '2026-01-16 14:45:00';
        $task->save();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSeeText('Task Information')
            ->assertSeeText('Created')
            ->assertSeeText('Last updated')
            ->assertSee('id="taskCreatedAt"', false)
            ->assertSee('id="taskUpdatedAt"', false)
            ->assertSeeText('Jan 15, 2026 10:30 AM')
            ->assertSeeText('Jan 16, 2026 2:45 PM');
    }

    public function test_editing_form_handles_null_description(): void
    {
        $task = $this->createSampleTask([
            'description' => null,
        ]);

        $response = $this->get(
            route('tasks.edit', $task)
        );

        $response->assertOk();

        $this->assertMatchesRegularExpression(
            '/<textarea\b[^>]*name="description"[^>]*>\s*<\/textarea>/s',
            $response->getContent()
        );
    }

    public function test_editing_form_contains_accessibility_and_submission_hooks(): void
    {
        $task = $this->createSampleTask();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('for="title"', false)
            ->assertSee('for="description"', false)
            ->assertSee('for="status"', false)
            ->assertSee(
                'aria-describedby="titleHelp titleCharacterCount',
                false
            )
            ->assertSee('data-task-form', false)
            ->assertSee('data-submit-button', false)
            ->assertSee('data-loading-text="Saving..."', false)
            ->assertSee('id="editTaskButton"', false);
    }

    public function test_editing_form_displays_title_validation_error(): void
    {
        $task = $this->createSampleTask();

        $this->from(route('tasks.edit', $task))
            ->put(route('tasks.update', $task), [
                'title' => '',
                'description' => 'Attempted description',
                'status' => Task::STATUS_COMPLETED,
            ])
            ->assertRedirect(route('tasks.edit', $task))
            ->assertSessionHasErrors('title');

        $response = $this->get(
            route('tasks.edit', $task)
        );

        $response->assertOk()
            ->assertSeeText(
                'Please correct the following errors:'
            )
            ->assertSee('id="titleError"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSeeText('The title field is required.');

        $this->assertMatchesRegularExpression(
            '/class="\s*form-control\s+is-invalid\s*"/',
            $response->getContent()
        );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task title',
            'description' => 'Original task description',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_editing_form_displays_status_validation_error(): void
    {
        $task = $this->createSampleTask();

        $this->from(route('tasks.edit', $task))
            ->put(route('tasks.update', $task), [
                'title' => 'Attempted updated title',
                'status' => 'invalid-status',
            ])
            ->assertRedirect(route('tasks.edit', $task))
            ->assertSessionHasErrors('status');

        $response = $this->get(
            route('tasks.edit', $task)
        );

        $response->assertOk()
            ->assertSee('id="statusError"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSeeText('The selected status is invalid.');

        $this->assertMatchesRegularExpression(
            '/class="\s*custom-select\s+is-invalid\s*"/',
            $response->getContent()
        );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task title',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_editing_form_preserves_previous_input_after_validation_failure(): void
    {
        $task = $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->from(route('tasks.edit', $task))
            ->put(route('tasks.update', $task), [
                'title' => str_repeat('A', 256),
                'description' => 'Preserve this attempted description',
                'status' => Task::STATUS_PENDING,
            ])
            ->assertRedirect(route('tasks.edit', $task))
            ->assertSessionHasErrors('title');

        $response = $this->get(
            route('tasks.edit', $task)
        );

        $response->assertOk()
            ->assertSee(
                'value="'.str_repeat('A', 256).'"',
                false
            )
            ->assertSeeText(
                'Preserve this attempted description'
            )
            ->assertSee(
                'class="task-status status-completed"',
                false
            );

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="pending"[^>]*\bselected\b[^>]*>/s',
            $response->getContent()
        );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task title',
            'description' => 'Original task description',
            'status' => Task::STATUS_COMPLETED,
        ]);
    }

    public function test_styled_editing_form_can_update_existing_task(): void
    {
        $task = $this->createSampleTask([
            'position' => 7,
        ]);

        $originalCreatedAt = $task->created_at
            ->toDateTimeString();

        $this->from(route('tasks.edit', $task))
            ->post(route('tasks.update', $task), [
                '_method' => 'PUT',
                'title' => 'Updated task title',
                'description' => 'Updated task description',
                'status' => Task::STATUS_COMPLETED,
            ])
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task updated successfully.'
            );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated task title',
            'description' => 'Updated task description',
            'status' => Task::STATUS_COMPLETED,
            'position' => 7,
        ]);

        $this->assertDatabaseCount('tasks', 1);

        $this->assertSame(
            $originalCreatedAt,
            $task->refresh()->created_at->toDateTimeString()
        );
    }

    public function test_editing_nonexistent_task_returns_not_found(): void
    {
        $this->get(route('tasks.edit', 999999))
            ->assertNotFound();
    }
}
