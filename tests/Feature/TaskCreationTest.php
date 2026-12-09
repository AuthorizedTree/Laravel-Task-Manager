<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_can_be_created(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => 'Build Task Manager',
            'description' => 'Complete the youbloom coding test',
            'status' => Task::STATUS_PENDING,
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Task created successfully.')
            ->assertJsonPath('task.title', 'Build Task Manager')
            ->assertJsonPath('task.status', Task::STATUS_PENDING)
            ->assertJsonPath('task.position', 1);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Build Task Manager',
            'description' => 'Complete the youbloom coding test',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ]);
    }

    public function test_description_is_optional(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => 'Task without description',
            'status' => Task::STATUS_PENDING,
        ]);

        $response->assertCreated()
            ->assertJsonPath('task.description', null);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Task without description',
            'description' => null,
        ]);
    }

    public function test_title_is_required(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'status' => Task::STATUS_PENDING,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_status_is_required(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => 'Missing status test',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_invalid_status_is_rejected(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => 'Invalid status test',
            'status' => 'invalid',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_title_cannot_exceed_255_characters(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => str_repeat('A', 256),
            'status' => Task::STATUS_PENDING,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_task_position_is_assigned_automatically(): void
    {
        Task::create([
            'title' => 'Existing task',
            'status' => Task::STATUS_PENDING,
            'position' => 5,
        ]);

        $response = $this->postJson(route('tasks.store'), [
            'title' => 'New task',
            'status' => Task::STATUS_PENDING,
        ]);

        $response->assertCreated()
            ->assertJsonPath('task.position', 6);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New task',
            'position' => 6,
        ]);
    }

    public function test_user_cannot_control_initial_position(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => 'Protected position test',
            'status' => Task::STATUS_PENDING,
            'position' => 999,
        ]);

        $response->assertCreated()
            ->assertJsonPath('task.position', 1);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Protected position test',
            'position' => 1,
        ]);
    }

    public function test_task_can_be_created_as_completed(): void
    {
        $response = $this->postJson(route('tasks.store'), [
            'title' => 'Completed task',
            'status' => Task::STATUS_COMPLETED,
        ]);

        $response->assertCreated()
            ->assertJsonPath('task.status', Task::STATUS_COMPLETED);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Completed task',
            'status' => Task::STATUS_COMPLETED,
        ]);
    }
}
