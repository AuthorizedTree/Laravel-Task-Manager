<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskLayoutTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTask(): Task
    {
        return Task::create([
            'title' => 'Layout test task',
            'description' => 'Testing the shared Blade layout',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ]);
    }

    public function test_dashboard_has_correct_page_title(): void
    {
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee(
                '<title>Dashboard | Task Manager</title>',
                false
            );
    }

    public function test_creation_page_has_correct_page_title(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee(
                '<title>Create Task | Task Manager</title>',
                false
            );
    }

    public function test_editing_page_has_correct_page_title(): void
    {
        $task = $this->createSampleTask();

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee(
                '<title>Edit Task | Task Manager</title>',
                false
            );
    }

    public function test_all_task_pages_display_shared_footer(): void
    {
        $task = $this->createSampleTask();

        $urls = [
            route('tasks.index'),
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSeeText(
                    'Built with Laravel and Bootstrap 4.'
                );
        }
    }

    public function test_all_task_pages_include_csrf_metadata(): void
    {
        $task = $this->createSampleTask();

        $urls = [
            route('tasks.index'),
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee(
                    '<meta name="csrf-token"',
                    false
                );
        }
    }

    public function test_all_task_pages_have_shared_content_container(): void
    {
        $task = $this->createSampleTask();

        $urls = [
            route('tasks.index'),
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('id="main-content"', false);
        }
    }

    public function test_dashboard_contains_only_one_document_structure(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk();

        $html = $response->getContent();

        $this->assertSame(
            1,
            substr_count($html, '<!DOCTYPE html>')
        );

        $this->assertSame(
            1,
            substr_count($html, '<head>')
        );

        $this->assertSame(
            1,
            substr_count($html, '</body>')
        );

        $this->assertSame(
            1,
            substr_count($html, '</html>')
        );
    }

    public function test_json_response_does_not_include_html_layout(): void
    {
        $response = $this->getJson(
            route('tasks.index')
        );

        $response->assertOk()
            ->assertJsonPath('count', 0)
            ->assertJsonCount(0, 'tasks')
            ->assertDontSee('<!DOCTYPE html>', false);
    }
}
