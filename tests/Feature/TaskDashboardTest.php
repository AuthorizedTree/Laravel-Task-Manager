<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTask(array $attributes = []): Task
    {
        return Task::create(array_merge([
            'title' => 'Dashboard sample task',
            'description' => 'Sample task description',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ], $attributes));
    }

    public function test_empty_dashboard_has_zero_statistics(): void
    {
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertViewHas('statistics', [
                'total' => 0,
                'pending' => 0,
                'completed' => 0,
            ]);
    }

    public function test_dashboard_statistics_are_calculated_correctly(): void
    {
        $this->createSampleTask([
            'status' => Task::STATUS_PENDING,
        ]);

        $this->createSampleTask([
            'status' => Task::STATUS_PENDING,
        ]);

        $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertViewHas('statistics', [
                'total' => 3,
                'pending' => 2,
                'completed' => 1,
            ]);
    }

    public function test_statistics_change_after_task_creation(): void
    {
        $this->postJson(route('tasks.store'), [
            'title' => 'New dashboard task',
            'status' => Task::STATUS_PENDING,
        ])->assertCreated();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertViewHas('statistics', [
                'total' => 1,
                'pending' => 1,
                'completed' => 0,
            ]);
    }

    public function test_statistics_change_after_status_update(): void
    {
        $task = $this->createSampleTask();

        $this->putJson(route('tasks.update', $task), [
            'title' => $task->title,
            'description' => $task->description,
            'status' => Task::STATUS_COMPLETED,
        ])->assertOk();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertViewHas('statistics', [
                'total' => 1,
                'pending' => 0,
                'completed' => 1,
            ]);
    }

    public function test_statistics_change_after_task_deletion(): void
    {
        $task = $this->createSampleTask();

        $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->deleteJson(route('tasks.destroy', $task))
            ->assertOk();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertViewHas('statistics', [
                'total' => 1,
                'pending' => 0,
                'completed' => 1,
            ]);
    }

    public function test_dashboard_displays_statistics_cards(): void
    {
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('Total Tasks')
            ->assertSeeText('Pending Tasks')
            ->assertSeeText('Completed Tasks')
            ->assertSee('id="total-task-count"', false)
            ->assertSee('id="pending-task-count"', false)
            ->assertSee('id="completed-task-count"', false);
    }

    public function test_dashboard_displays_formatted_creation_date(): void
    {
        $task = $this->createSampleTask();

        $task->created_at = '2026-01-15 12:00:00';
        $task->save();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('Jan 15, 2026')
            ->assertSee('datetime="2026-01-15"', false);
    }

    public function test_dashboard_displays_missing_description_placeholder(): void
    {
        $this->createSampleTask([
            'description' => null,
        ]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('No description');
    }

    public function test_dashboard_displays_correct_status_styles(): void
    {
        $this->createSampleTask([
            'status' => Task::STATUS_PENDING,
        ]);

        $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('class="task-status status-pending"', false)
            ->assertSee('class="task-status status-completed"', false);
    }

    public function test_task_row_contains_correct_action_urls(): void
    {
        $task = $this->createSampleTask();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee(
                'data-task-id="'.$task->id.'"',
                false
            )
            ->assertSee(
                'href="'.route('tasks.edit', $task).'"',
                false
            )
            ->assertSee(
                'data-delete-url="'.route('tasks.destroy', $task).'"',
                false
            );
    }

    public function test_dashboard_has_one_shared_deletion_modal(): void
    {
        $this->createSampleTask();

        $this->createSampleTask([
            'title' => 'Another task',
            'position' => 2,
        ]);

        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee('id="deleteTaskModal"', false)
            ->assertSee('id="deleteTaskForm"', false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('name="_token"', false);

        $this->assertSame(
            1,
            substr_count(
                $response->getContent(),
                'id="deleteTaskModal"'
            )
        );
    }

    public function test_dashboard_has_responsive_task_table(): void
    {
        $this->createSampleTask();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee('class="table-responsive"', false)
            ->assertSee('class="table table-hover task-table mb-0"', false);
    }
}
