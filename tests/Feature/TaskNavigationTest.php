<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskNavigationTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTask(): Task
    {
        return Task::create([
            'title' => 'Navigation test task',
            'description' => 'Testing shared navigation',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ]);
    }

    public function test_all_task_pages_display_navigation(): void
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
                    'aria-label="Main navigation"',
                    false
                )
                ->assertSeeText('Dashboard')
                ->assertSeeText('Create Task');
        }
    }

    public function test_navigation_contains_correct_route_links(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee(
                'href="'.route('tasks.index').'"',
                false
            )
            ->assertSee(
                'href="'.route('tasks.create').'"',
                false
            );
    }

    public function test_dashboard_navigation_link_is_active(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee(
                'class="nav-link app-nav-link active"',
                false
            )
            ->assertSee(
                'aria-current="page"',
                false
            );
    }

    public function test_create_task_navigation_link_is_active(): void
    {
        $response = $this->get(route('tasks.create'));

        $response->assertOk()
            ->assertSee(
                'class="btn btn-primary app-create-link active"',
                false
            )
            ->assertSee(
                'aria-current="page"',
                false
            )
            ->assertDontSee(
                'class="nav-link app-nav-link active"',
                false
            );
    }

    public function test_editing_page_has_no_incorrect_active_link(): void
    {
        $task = $this->createSampleTask();

        $response = $this->get(
            route('tasks.edit', $task)
        );

        $response->assertOk()
            ->assertDontSee(
                'aria-current="page"',
                false
            );
    }

    public function test_navigation_contains_mobile_toggle(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee(
                'data-toggle="collapse"',
                false
            )
            ->assertSee(
                'data-target="#mainNavbar"',
                false
            )
            ->assertSee(
                'aria-controls="mainNavbar"',
                false
            )
            ->assertSee(
                'id="mainNavbar"',
                false
            );
    }

    public function test_application_logo_exists_and_is_displayed(): void
    {
        $this->assertFileExists(
            public_path('images/logo.svg')
        );

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee(
                'src="'.asset('images/logo.svg').'"',
                false
            );
    }

    public function test_application_favicon_is_configured(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee(
                'rel="icon"',
                false
            )
            ->assertSee(
                'type="image/svg+xml"',
                false
            )
            ->assertSee(
                'href="'.asset('images/logo.svg').'"',
                false
            );
    }
}
