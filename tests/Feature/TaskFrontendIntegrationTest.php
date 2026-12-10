<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskFrontendIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function createSampleTask(
        array $attributes = []
    ): Task {
        return Task::create(array_merge([
            'title' => 'Frontend integration task',
            'description' => 'Testing responsive frontend markup',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ], $attributes));
    }

    public function test_all_task_pages_have_responsive_viewport_metadata(): void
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
                ->assertSee('name="viewport"', false)
                ->assertSee(
                    'content="width=device-width, initial-scale=1.0"',
                    false
                );
        }
    }

    public function test_all_task_pages_have_accessible_skip_link(): void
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
                    'href="#main-content"',
                    false
                )
                ->assertSeeText('Skip to main content')
                ->assertSee(
                    'id="main-content"',
                    false
                )
                ->assertSee(
                    'tabindex="-1"',
                    false
                );
        }
    }

    public function test_navigation_uses_responsive_bootstrap_classes(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee('navbar-expand-md')
            ->assertSee('navbar-toggler')
            ->assertSee('navbar-collapse')
            ->assertSee(
                'aria-controls="mainNavbar"',
                false
            )
            ->assertSee(
                'aria-expanded="false"',
                false
            );
    }

    public function test_dashboard_statistics_use_responsive_grid(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertOk();

        $this->assertSame(
            3,
            substr_count(
                $response->getContent(),
                'col-12 col-md-4 mb-3'
            )
        );
    }

    public function test_task_table_contains_responsive_and_accessible_markup(): void
    {
        $this->createSampleTask();

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee(
                'class="table-responsive"',
                false
            )
            ->assertSee(
                'scope="col"',
                false
            )
            ->assertSee(
                'class="sr-only"',
                false
            )
            ->assertSeeText(
                'List of tasks with creation dates,'
            );
    }

    public function test_both_task_forms_use_shared_responsive_wrapper(): void
    {
        $task = $this->createSampleTask();

        $urls = [
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee(
                    'class="task-form-wrapper"',
                    false
                )
                ->assertSee(
                    'class="card task-form-card"',
                    false
                )
                ->assertSee(
                    'class="task-form-actions"',
                    false
                )
                ->assertSee(
                    'data-task-form',
                    false
                );
        }
    }

    public function test_both_task_forms_associate_labels_with_inputs(): void
    {
        $task = $this->createSampleTask();

        $urls = [
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);

            $response->assertOk();

            foreach (['title', 'description', 'status'] as $field) {
                $response
                    ->assertSee(
                        'for="'.$field.'"',
                        false
                    )
                    ->assertSee(
                        'id="'.$field.'"',
                        false
                    )
                    ->assertSee(
                        'name="'.$field.'"',
                        false
                    );
            }
        }
    }

    public function test_dashboard_safely_displays_maximum_length_title(): void
    {
        $longTitle = str_repeat('A', 255);

        $task = $this->createSampleTask([
            'title' => $longTitle,
        ]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText($longTitle)
            ->assertSee(
                'data-task-title="'.$longTitle.'"',
                false
            );

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee(
                'value="'.$longTitle.'"',
                false
            )
            ->assertSeeText('255/255');
    }

    public function test_dashboard_preserves_multiline_description(): void
    {
        $description = "First line\nSecond line\nThird line";

        $this->createSampleTask([
            'description' => $description,
        ]);

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSee($description);
    }

    public function test_task_pages_do_not_contain_duplicate_html_ids(): void
    {
        $task = $this->createSampleTask();

        $this->createSampleTask([
            'title' => 'Second frontend task',
            'position' => 2,
        ]);

        $urls = [
            route('tasks.index'),
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $response = $this->get($url);

            $response->assertOk();

            $document = new \DOMDocument;

            $document->loadHTML(
                $response->getContent(),
                LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET
            );

            $xpath = new \DOMXPath($document);

            $elements = $xpath->query('//*[@id]');

            $ids = [];

            foreach ($elements as $element) {
                $ids[] = $element->getAttribute('id');
            }

            $this->assertSame(
                count($ids),
                count(array_unique($ids)),
                'Duplicate HTML IDs found on '.$url
            );
        }
    }
}
