<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskUpdateTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a sample task for testing.
     */
    private function createSampleTask(): Task
    {
        return Task::create([
            'title' => 'Original task',
            'description' => 'Original description',
            'status' => Task::STATUS_PENDING,
            'position' => 5,
        ]);
    }

    public function test_existing_task_can_be_retrieved_for_editing(): void
    {
        $task = $this->createSampleTask();

        $response = $this->getJson(
            route('tasks.edit', $task)
        );

        $response->assertOk()
            ->assertJsonPath(
                'message',
                'Task retrieved successfully.'
            )
            ->assertJsonPath('task.id', $task->id)
            ->assertJsonPath('task.title', 'Original task')
            ->assertJsonPath(
                'task.description',
                'Original description'
            )
            ->assertJsonPath(
                'task.status',
                Task::STATUS_PENDING
            );
    }

    public function test_task_can_be_updated(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
                'description' => 'Updated description',
                'status' => Task::STATUS_COMPLETED,
            ]
        );

        $response->assertOk()
            ->assertJsonPath(
                'message',
                'Task updated successfully.'
            )
            ->assertJsonPath('task.id', $task->id)
            ->assertJsonPath('task.title', 'Updated task')
            ->assertJsonPath(
                'task.description',
                'Updated description'
            )
            ->assertJsonPath(
                'task.status',
                Task::STATUS_COMPLETED
            );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated task',
            'description' => 'Updated description',
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_description_can_be_removed(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
                'description' => null,
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertOk()
            ->assertJsonPath('task.description', null);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'description' => null,
        ]);
    }

    public function test_title_is_required_when_updating(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task',
        ]);
    }

    public function test_status_is_required_when_updating(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_invalid_status_is_rejected_when_updating(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
                'status' => 'invalid',
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_updated_title_cannot_exceed_255_characters(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => str_repeat('A', 256),
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Original task',
        ]);
    }

    public function test_task_position_is_preserved_when_updating(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
                'status' => Task::STATUS_PENDING,
                'position' => 999,
            ]
        );

        $response->assertOk()
            ->assertJsonPath('task.position', 5);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'position' => 5,
        ]);
    }

    public function test_task_id_and_creation_date_are_preserved(): void
    {
        $task = $this->createSampleTask();

        $originalId = $task->id;
        $originalCreatedAt = $task->created_at->toDateTimeString();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
                'status' => Task::STATUS_COMPLETED,
                'id' => 999999,
                'created_at' => '2000-01-01 00:00:00',
            ]
        );

        $response->assertOk()
            ->assertJsonPath('task.id', $originalId);

        $task->refresh();

        $this->assertSame($originalId, $task->id);

        $this->assertSame(
            $originalCreatedAt,
            $task->created_at->toDateTimeString()
        );

        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_nonexistent_task_cannot_be_retrieved_for_editing(): void
    {
        $response = $this->getJson(
            route('tasks.edit', ['task' => 999999])
        );

        $response->assertNotFound();
    }

    public function test_nonexistent_task_cannot_be_updated(): void
    {
        $response = $this->putJson(
            route('tasks.update', ['task' => 999999]),
            [
                'title' => 'Updated task',
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertNotFound();

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_completed_task_can_be_marked_as_pending(): void
    {
        $task = $this->createSampleTask();

        $task->update([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => $task->title,
                'description' => $task->description,
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertOk()
            ->assertJsonPath(
                'task.status',
                Task::STATUS_PENDING
            );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_invalid_description_type_is_rejected(): void
    {
        $task = $this->createSampleTask();

        $response = $this->putJson(
            route('tasks.update', $task),
            [
                'title' => 'Updated task',
                'description' => ['invalid description'],
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['description']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'description' => 'Original description',
        ]);
    }

    public function test_task_can_be_updated_using_patch(): void
    {
        $task = $this->createSampleTask();

        $response = $this->patchJson(
            route('tasks.update', $task),
            [
                'title' => 'Patched task',
                'description' => 'Patched description',
                'status' => Task::STATUS_COMPLETED,
            ]
        );

        $response->assertOk()
            ->assertJsonPath('task.title', 'Patched task');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Patched task',
            'status' => Task::STATUS_COMPLETED,
        ]);
    }
}
