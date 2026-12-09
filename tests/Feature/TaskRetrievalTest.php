<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskRetrievalTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a sample task for retrieval testing.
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

    public function test_empty_task_list_can_be_retrieved(): void
    {
        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath(
                'message',
                'Tasks retrieved successfully.'
            )
            ->assertJsonPath('count', 0)
            ->assertJsonCount(0, 'tasks');
    }

    public function test_all_tasks_can_be_retrieved(): void
    {
        $this->createSampleTask([
            'title' => 'First task',
            'position' => 1,
        ]);

        $this->createSampleTask([
            'title' => 'Second task',
            'position' => 2,
        ]);

        $this->createSampleTask([
            'title' => 'Third task',
            'position' => 3,
        ]);

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('count', 3)
            ->assertJsonCount(3, 'tasks');
    }

    public function test_tasks_are_ordered_by_position(): void
    {
        $thirdTask = $this->createSampleTask([
            'position' => 3,
        ]);

        $firstTask = $this->createSampleTask([
            'position' => 1,
        ]);

        $secondTask = $this->createSampleTask([
            'position' => 2,
        ]);

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('tasks.0.id', $firstTask->id)
            ->assertJsonPath('tasks.1.id', $secondTask->id)
            ->assertJsonPath('tasks.2.id', $thirdTask->id);
    }

    public function test_newer_tasks_appear_first_when_positions_match(): void
    {
        $newerTask = $this->createSampleTask([
            'title' => 'Newer task',
            'position' => 1,
        ]);

        $newerTask->created_at = now();
        $newerTask->save();

        $olderTask = $this->createSampleTask([
            'title' => 'Older task',
            'position' => 1,
        ]);

        $olderTask->created_at = now()->subDay();
        $olderTask->save();

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('tasks.0.id', $newerTask->id)
            ->assertJsonPath('tasks.1.id', $olderTask->id);
    }

    public function test_id_breaks_ties_when_positions_and_dates_match(): void
    {
        $timestamp = now()->startOfSecond();

        $firstTask = $this->createSampleTask([
            'position' => 1,
        ]);

        $firstTask->created_at = $timestamp;
        $firstTask->save();

        $secondTask = $this->createSampleTask([
            'position' => 1,
        ]);

        $secondTask->created_at = $timestamp;
        $secondTask->save();

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('tasks.0.id', $secondTask->id)
            ->assertJsonPath('tasks.1.id', $firstTask->id);
    }

    public function test_task_response_contains_required_attributes(): void
    {
        $task = $this->createSampleTask();

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonStructure([
                'message',
                'count',
                'tasks' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'status',
                        'position',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ])
            ->assertJsonPath('tasks.0.id', $task->id);
    }

    public function test_pending_and_completed_tasks_are_both_returned(): void
    {
        $pendingTask = $this->createSampleTask([
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ]);

        $completedTask = $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
            'position' => 2,
        ]);

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('count', 2)
            ->assertJsonPath('tasks.0.id', $pendingTask->id)
            ->assertJsonPath('tasks.0.status', Task::STATUS_PENDING)
            ->assertJsonPath('tasks.1.id', $completedTask->id)
            ->assertJsonPath('tasks.1.status', Task::STATUS_COMPLETED);
    }

    public function test_task_with_null_description_can_be_retrieved(): void
    {
        $task = $this->createSampleTask([
            'description' => null,
        ]);

        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('tasks.0.id', $task->id)
            ->assertJsonPath('tasks.0.description', null);
    }

    public function test_task_retrieval_does_not_modify_database_records(): void
    {
        $task = $this->createSampleTask();

        // Retrieve the original persisted database attributes.
        $originalAttributes = $task->refresh()->getAttributes();

        // Request the task list.
        $this->getJson(
            route('tasks.index')
        )->assertOk();

        // Retrieve the attributes after the request.
        $currentAttributes = $task->refresh()->getAttributes();

        // Normalize attribute ordering before comparison.
        ksort($originalAttributes);
        ksort($currentAttributes);

        // Verify that no attributes were modified.
        $this->assertSame(
            $originalAttributes,
            $currentAttributes
        );

        $this->assertDatabaseCount('tasks', 1);
    }

    public function test_empty_dashboard_displays_empty_state(): void
    {
        $response = $this->get(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertViewIs('tasks.index')
            ->assertSeeText('No tasks found.');
    }

    public function test_dashboard_displays_task_information(): void
    {
        $this->createSampleTask([
            'title' => 'Dashboard test task',
            'description' => 'Dashboard test description',
            'status' => Task::STATUS_COMPLETED,
        ]);

        $response = $this->get(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertSeeText('Dashboard test task')
            ->assertSeeText('Dashboard test description')
            ->assertSeeText('Completed');
    }

    public function test_task_title_is_escaped_in_dashboard(): void
    {
        $title = '<script>alert("test")</script>';

        $this->createSampleTask([
            'title' => $title,
        ]);

        $response = $this->get(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertSee($title)
            ->assertDontSee($title, false);
    }
}
