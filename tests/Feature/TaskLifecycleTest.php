<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_complete_json_task_lifecycle(): void
    {
        // CREATE: Create a new task.
        $createResponse = $this->postJson(
            route('tasks.store'),
            [
                'title' => 'Lifecycle test task',
                'description' => 'Original description',
                'status' => Task::STATUS_PENDING,
            ]
        );

        $createResponse->assertCreated();

        $taskId = $createResponse->json('task.id');

        $this->assertDatabaseHas('tasks', [
            'id' => $taskId,
            'title' => 'Lifecycle test task',
            'status' => Task::STATUS_PENDING,
        ]);

        // READ: Retrieve the task list.
        $this->getJson(route('tasks.index'))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('tasks.0.id', $taskId);

        // READ: Retrieve the individual task for editing.
        $this->getJson(
            route('tasks.edit', ['task' => $taskId])
        )->assertOk()
            ->assertJsonPath('task.id', $taskId)
            ->assertJsonPath(
                'task.title',
                'Lifecycle test task'
            );

        // UPDATE: Modify the existing task.
        $this->putJson(
            route('tasks.update', ['task' => $taskId]),
            [
                'title' => 'Updated lifecycle task',
                'description' => 'Updated description',
                'status' => Task::STATUS_COMPLETED,
            ]
        )->assertOk()
            ->assertJsonPath(
                'task.status',
                Task::STATUS_COMPLETED
            );

        $this->assertDatabaseHas('tasks', [
            'id' => $taskId,
            'title' => 'Updated lifecycle task',
            'description' => 'Updated description',
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->assertDatabaseCount('tasks', 1);

        // DELETE: Remove the task.
        $this->deleteJson(
            route('tasks.destroy', ['task' => $taskId])
        )->assertOk();

        $this->assertDatabaseMissing('tasks', [
            'id' => $taskId,
        ]);

        // Verify the final database state.
        $this->getJson(route('tasks.index'))
            ->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonCount(0, 'tasks');

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_complete_web_task_lifecycle(): void
    {
        // Verify the initial dashboard.
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('No tasks found.');

        // Verify the creation page.
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertViewIs('tasks.create');

        // Submit the creation form.
        $this->post(route('tasks.store'), [
            'title' => 'Web lifecycle task',
            'description' => 'Created through a browser form',
            'status' => Task::STATUS_PENDING,
        ])->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task created successfully.'
            );

        $task = Task::where(
            'title',
            'Web lifecycle task'
        )->firstOrFail();

        // Verify the task appears on the dashboard.
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('Web lifecycle task');

        // Verify the editing page.
        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertViewIs('tasks.edit');

        // Submit the editing form.
        $this->put(route('tasks.update', $task), [
            'title' => 'Updated web lifecycle task',
            'description' => 'Updated through a browser form',
            'status' => Task::STATUS_COMPLETED,
        ])->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task updated successfully.'
            );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated web lifecycle task',
            'status' => Task::STATUS_COMPLETED,
        ]);

        // Verify updated content.
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('Updated web lifecycle task')
            ->assertSeeText('Completed');

        // Submit a deletion request.
        $this->delete(route('tasks.destroy', $task))
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task deleted successfully.'
            );

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);

        // Verify the dashboard returns to its empty state.
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('No tasks found.');

        $this->assertDatabaseCount('tasks', 0);
    }
}
