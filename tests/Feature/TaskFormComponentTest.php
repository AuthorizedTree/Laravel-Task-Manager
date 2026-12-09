<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class TaskFormComponentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag);
    }

    private function createSampleTask(
        array $attributes = []
    ): Task {
        return Task::create(array_merge([
            'title' => 'Component test task',
            'description' => 'Component test description',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ], $attributes));
    }

    public function test_shared_task_fields_render_without_existing_task(): void
    {
        $view = $this->blade(
            '<x-task.fields />'
        );

        $view->assertSee('name="title"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="status"', false)
            ->assertSee('value=""', false)
            ->assertSee('maxlength="255"', false)
            ->assertSee('0/255');
    }

    public function test_shared_task_fields_render_existing_task_values(): void
    {
        $task = $this->createSampleTask([
            'status' => Task::STATUS_COMPLETED,
        ]);

        $view = $this->blade(
            '<x-task.fields :task="$task" />',
            ['task' => $task]
        );

        $view->assertSee(
            'value="Component test task"',
            false
        )->assertSee(
            'Component test description'
        );

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="completed"[^>]*\bselected\b[^>]*>/s',
            (string) $view
        );
    }

    public function test_input_component_merges_custom_attributes(): void
    {
        $view = $this->blade(
            '<x-form.input
                name="example"
                label="Example Field"
                class="custom-input"
                autocomplete="off"
                :required="true"
            />'
        );

        $view->assertSee('form-control')
            ->assertSee('custom-input')
            ->assertSee('autocomplete="off"', false)
            ->assertSee('name="example"', false)
            ->assertSee('required');
    }

    public function test_form_actions_component_renders_custom_slot(): void
    {
        $view = $this->blade(
            '<x-form.actions
                cancel-url="/tasks"
                submit-id="exampleButton"
                submit-label="Example Submit"
                loading-text="Processing..."
            >
                <span id="custom-slot">
                    Additional content
                </span>
            </x-form.actions>'
        );

        $view->assertSee('id="custom-slot"', false)
            ->assertSee('Additional content')
            ->assertSee('Example Submit')
            ->assertSee(
                'data-loading-text="Processing..."',
                false
            );
    }

    public function test_input_component_escapes_html_in_field_value(): void
    {
        $value = '"><script>alert("test")</script>';

        $view = $this->blade(
            '<x-form.input
                name="example"
                label="Example Field"
                :value="$value"
            />',
            ['value' => $value]
        );

        $view->assertSee(
            'value="'.e($value).'"',
            false
        );

        $view->assertDontSee(
            '<script>alert("test")</script>',
            false
        );
    }

    public function test_creation_form_handles_malformed_array_input(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => ['invalid-title'],
                'description' => ['invalid-description'],
                'status' => Task::STATUS_PENDING,
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors([
                'title',
                'description',
            ]);

        $response = $this->get(
            route('tasks.create')
        );

        $response->assertOk()
            ->assertSee('id="titleError"', false)
            ->assertSee('id="descriptionError"', false);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_editing_form_handles_malformed_array_input(): void
    {
        $task = $this->createSampleTask();

        $this->from(route('tasks.edit', $task))
            ->put(route('tasks.update', $task), [
                'title' => ['invalid-title'],
                'description' => ['invalid-description'],
                'status' => ['invalid-status'],
            ])
            ->assertRedirect(route('tasks.edit', $task))
            ->assertSessionHasErrors([
                'title',
                'description',
                'status',
            ]);

        $this->get(route('tasks.edit', $task))
            ->assertOk()
            ->assertSee('id="titleError"', false)
            ->assertSee('id="descriptionError"', false)
            ->assertSee('id="statusError"', false);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Component test task',
            'description' => 'Component test description',
            'status' => Task::STATUS_PENDING,
        ]);
    }

    public function test_invalid_status_selects_placeholder(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => 'Invalid status test',
                'status' => 'invalid-status',
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('status');

        $response = $this->get(
            route('tasks.create')
        );

        $response->assertOk();

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value=""[^>]*\bselected\b[^>]*>/s',
            $response->getContent()
        );

        $this->assertDoesNotMatchRegularExpression(
            '/<option\b[^>]*value="pending"[^>]*\bselected\b[^>]*>/s',
            $response->getContent()
        );
    }
}
