<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskWebResponseTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTask(): Task
    {
        return Task::create([
            'title' => 'Sample task',
            'description' => 'Sample description',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ]);
    }

    public function test_task_index_returns_a_view(): void
    {
        $task = $this->createSampleTask();

        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertViewIs('tasks.index')
            ->assertViewHas('tasks')
            ->assertSee($task->title);
    }

    public function test_creation_page_returns_a_view(): void
    {
        $response = $this->get(route('tasks.create'));

        $response->assertOk()
            ->assertViewIs('tasks.create');
    }

    public function test_editing_page_returns_a_view(): void
    {
        $task = $this->createSampleTask();

        $response = $this->get(
            route('tasks.edit', $task)
        );

        $response->assertOk()
            ->assertViewIs('tasks.edit')
            ->assertViewHas('task', function ($viewTask) use ($task) {
                return $viewTask->is($task);
            });
    }

    public function test_web_creation_redirects_with_success_message(): void
    {
        $response = $this->post(route('tasks.store'), [
            'title' => 'Browser task',
            'description' => 'Created through web form',
            'status' => Task::STATUS_PENDING,
        ]);

        $response->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task created successfully.'
            );

        $this->assertDatabaseHas('tasks', [
            'title' => 'Browser task',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_web_update_redirects_with_success_message(): void
    {
        $task = $this->createSampleTask();

        $response = $this->put(
            route('tasks.update', $task),
            [
                'title' => 'Updated browser task',
                'description' => 'Updated through web form',
                'status' => Task::STATUS_COMPLETED,
            ]
        );

        $response->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task updated successfully.'
            );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated browser task',
            'status' => Task::STATUS_COMPLETED,
        ]);
    }

    public function test_web_deletion_redirects_with_success_message(): void
    {
        $task = $this->createSampleTask();

        $response = $this->delete(
            route('tasks.destroy', $task)
        );

        $response->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task deleted successfully.'
            );

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id,
        ]);
    }

    public function test_invalid_web_creation_redirects_with_errors(): void
    {
        $response = $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => '',
                'description' => 'Preserved description',
                'status' => Task::STATUS_PENDING,
            ]);

        $response->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors(['title'])
            ->assertSessionHasInput(
                'description',
                'Preserved description'
            );

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_invalid_web_update_redirects_with_errors(): void
    {
        $task = $this->createSampleTask();

        $response = $this->from(route('tasks.edit', $task))
            ->put(route('tasks.update', $task), [
                'title' => 'Invalid update',
                'status' => 'invalid',
            ]);

        $response->assertRedirect(route('tasks.edit', $task))
            ->assertSessionHasErrors(['status']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Sample task',
            'status' => Task::STATUS_PENDING,
        ]);
    }
}
