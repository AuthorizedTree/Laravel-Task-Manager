<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskDeletionTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a sample task for testing.
     */
    private function createSampleTask(array $attributes = []): Task
    {
        return Task::create(array_merge([
            'title' => 'Sample task',
            'description' => 'Sample description',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ], $attributes));
    }

    public function test_task_can_be_deleted(): void
    {
        $task = $this->createSampleTask();

        $response = $this->deleteJson(
            route('tasks.destroy', $task)
        );

        $response->assertOk()
            ->assertJsonPath(
                'message',
                'Task deleted successfully.'
            );

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_pending_task_can_be_deleted(): void
    {
        $task = $this->createSampleTask([
            'status' => Task::STATUS_PENDING,
        ]);

        $this->deleteJson(
            route('tasks.destroy', $task)
        )->assertOk();

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_completed_task_can_be_deleted(): void
    {
        $task = $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->deleteJson(
            route('tasks.destroy', $task)
        )->assertOk();

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_nonexistent_task_cannot_be_deleted(): void
    {
        $task = $this->createSampleTask();

        $response = $this->deleteJson(
            route('tasks.destroy', [
                'task' => 999999,
            ])
        );

        $response->assertNotFound();

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
        ]);

        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_deleting_one_task_does_not_delete_other_tasks(): void
    {
        $firstTask = $this->createSampleTask([
            'title' => 'First task',
            'position' => 1,
        ]);

        $secondTask = $this->createSampleTask([
            'title' => 'Second task',
            'position' => 2,
        ]);

        $thirdTask = $this->createSampleTask([
            'title' => 'Third task',
            'position' => 3,
        ]);

        $this->deleteJson(
            route('tasks.destroy', $secondTask)
        )->assertOk();

        $this->assertDatabaseMissing('tasks', [
            'id' => $secondTask->id,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $firstTask->id,
            'title' => 'First task',
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $thirdTask->id,
            'title' => 'Third task',
        ]);

        $this->assertDatabaseCount('tasks', 2);
    }

    public function test_remaining_task_positions_are_preserved(): void
    {
        $firstTask = $this->createSampleTask([
            'position' => 1,
        ]);

        $secondTask = $this->createSampleTask([
            'position' => 2,
        ]);

        $thirdTask = $this->createSampleTask([
            'position' => 3,
        ]);

        $this->deleteJson(
            route('tasks.destroy', $secondTask)
        )->assertOk();

        $this->assertDatabaseHas('tasks', [
            'id' => $firstTask->id,
            'position' => 1,
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $thirdTask->id,
            'position' => 3,
        ]);
    }

    public function test_deleted_task_cannot_be_deleted_again(): void
    {
        $task = $this->createSampleTask();

        $url = route('tasks.destroy', $task);

        $this->deleteJson($url)->assertOk();

        $this->deleteJson($url)->assertNotFound();

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_deleted_task_no_longer_appears_in_task_list(): void
    {
        $task = $this->createSampleTask();

        $this->deleteJson(
            route('tasks.destroy', $task)
        )->assertOk();

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonCount(0, 'tasks');
    }

    public function test_deleted_task_cannot_be_retrieved_for_editing(): void
    {
        $task = $this->createSampleTask();

        $editUrl = route('tasks.edit', $task);

        $this->deleteJson(
            route('tasks.destroy', $task)
        )->assertOk();

        $this->getJson($editUrl)->assertNotFound();
    }

    public function test_deleted_task_cannot_be_updated(): void
    {
        $task = $this->createSampleTask();

        $updateUrl = route('tasks.update', $task);

        $this->deleteJson(
            route('tasks.destroy', $task)
        )->assertOk();

        $response = $this->putJson($updateUrl, [
            'title' => 'Updated deleted task',
            'status' => Task::STATUS_COMPLETED,
        ]);

        $response->assertNotFound();

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_new_task_receives_correct_position_after_deletion(): void
    {
        $this->createSampleTask([
            'position' => 1,
        ]);

        $middleTask = $this->createSampleTask([
            'position' => 2,
        ]);

        $this->createSampleTask([
            'position' => 3,
        ]);

        $this->deleteJson(
            route('tasks.destroy', $middleTask)
        )->assertOk();

        $response = $this->postJson(
            route('tasks.store'),
            [
                'title' => 'New task after deletion',
                'status' => Task::STATUS_PENDING,
            ]
        );

        $response->assertCreated()
            ->assertJsonPath('task.position', 4);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New task after deletion',
            'position' => 4,
        ]);

        $this->assertDatabaseCount('tasks', 3);
    }
}
