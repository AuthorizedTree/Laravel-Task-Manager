<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskCreateFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_creation_page_displays_styled_form(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertViewIs('tasks.create')
            ->assertSeeText('Task Details')
            ->assertSee('class="card task-form-card"', false)
            ->assertSee('id="createTaskForm"', false);
    }

    public function test_creation_form_uses_correct_action_and_method(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('method="POST"', false)
            ->assertSee(
                'action="'.route('tasks.store').'"',
                false
            )
            ->assertSee('name="_token"', false);
    }

    public function test_creation_form_displays_all_required_controls(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('id="title"', false)
            ->assertSee('name="title"', false)
            ->assertSee('id="description"', false)
            ->assertSee('name="description"', false)
            ->assertSee('id="status"', false)
            ->assertSee('name="status"', false);
    }

    public function test_creation_form_has_title_length_limit(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('maxlength="255"', false)
            ->assertSee('id="titleCharacterCount"', false)
            ->assertSeeText('0/255');
    }

    public function test_creation_form_defaults_to_pending_status(): void
    {
        $response = $this->get(route('tasks.create'));

        $response->assertOk();

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="pending"[^>]*\bselected\b[^>]*>/s',
            $response->getContent()
        );

        $this->assertDoesNotMatchRegularExpression(
            '/<option\b[^>]*value="completed"[^>]*\bselected\b[^>]*>/s',
            $response->getContent()
        );
    }

    public function test_creation_form_contains_accessibility_attributes(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('for="title"', false)
            ->assertSee('for="description"', false)
            ->assertSee('for="status"', false)
            ->assertSee(
                'aria-describedby="titleHelp titleCharacterCount',
                false
            );
    }

    public function test_creation_form_contains_submission_hooks(): void
    {
        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee('data-task-form', false)
            ->assertSee('data-submit-button', false)
            ->assertSee(
                'data-loading-text="Creating..."',
                false
            )
            ->assertSee('id="createTaskButton"', false);
    }

    public function test_creation_form_displays_title_validation_error(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => '',
                'description' => 'Validation test',
                'status' => Task::STATUS_PENDING,
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('title');

        $response = $this->get(route('tasks.create'));

        $response->assertOk()
            ->assertSeeText(
                'Please correct the following errors:'
            )
            ->assertSee('id="titleError"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSeeText('The title field is required.');

        $this->assertMatchesRegularExpression(
            '/class="\s*form-control\s+is-invalid\s*"/',
            $response->getContent()
        );

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_creation_form_displays_status_validation_error(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => 'Invalid status test',
                'status' => 'invalid-status',
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('status');

        $response = $this->get(route('tasks.create'));

        $response->assertOk()
            ->assertSee('id="statusError"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSeeText('The selected status is invalid.');

        $this->assertMatchesRegularExpression(
            '/class="\s*custom-select\s+is-invalid\s*"/',
            $response->getContent()
        );

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_creation_form_preserves_previous_description_and_status(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => '',
                'description' => 'Preserve this description',
                'status' => Task::STATUS_COMPLETED,
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('title');

        $response = $this->get(route('tasks.create'));

        $response->assertOk()
            ->assertSeeText('Preserve this description');

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="completed"[^>]*\bselected\b[^>]*>/s',
            $response->getContent()
        );
    }

    public function test_creation_form_preserves_previous_title(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => 'Preserve this title',
                'description' => 'Sample description',
                'status' => 'invalid-status',
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors('status');

        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertSee(
                'value="Preserve this title"',
                false
            );
    }

    public function test_styled_creation_form_can_create_task(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => 'Styled form test task',
                'description' => 'Created using the web form',
                'status' => Task::STATUS_PENDING,
            ])
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task created successfully.'
            );

        $this->assertDatabaseHas('tasks', [
            'title' => 'Styled form test task',
            'description' => 'Created using the web form',
            'status' => Task::STATUS_PENDING,
        ]);

        $this->assertDatabaseCount('tasks', 1);
    }
}
