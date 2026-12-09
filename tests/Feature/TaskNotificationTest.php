<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class TaskNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        View::share('errors', new ViewErrorBag);
    }

    private function createSampleTask(): Task
    {
        return Task::create([
            'title' => 'Notification test task',
            'description' => 'Testing application notifications',
            'status' => Task::STATUS_PENDING,
            'position' => 1,
        ]);
    }

    public function test_success_alert_component_renders_correctly(): void
    {
        $view = $this->blade(
            '<x-ui.alert type="success">
                Example success message
            </x-ui.alert>'
        );

        $view->assertSee('alert-success')
            ->assertSee('Success')
            ->assertSee('Example success message')
            ->assertSee('role="status"', false)
            ->assertSee('data-dismiss="alert"', false);
    }

    public function test_error_alert_component_renders_correctly(): void
    {
        $view = $this->blade(
            '<x-ui.alert type="danger">
                Example error message
            </x-ui.alert>'
        );

        $view->assertSee('alert-danger')
            ->assertSee('Error')
            ->assertSee('Example error message')
            ->assertSee('role="alert"', false);
    }

    public function test_warning_and_information_alerts_render_correctly(): void
    {
        $warning = $this->blade(
            '<x-ui.alert type="warning">
                Example warning
            </x-ui.alert>'
        );

        $warning->assertSee('alert-warning')
            ->assertSee('Warning')
            ->assertSee('Example warning')
            ->assertSee('role="alert"', false);

        $information = $this->blade(
            '<x-ui.alert type="info">
                Example information
            </x-ui.alert>'
        );

        $information->assertSee('alert-info')
            ->assertSee('Information')
            ->assertSee('Example information')
            ->assertSee('role="status"', false);
    }

    public function test_unsupported_alert_type_falls_back_to_information(): void
    {
        $view = $this->blade(
            '<x-ui.alert type="unknown">
                Fallback notification
            </x-ui.alert>'
        );

        $view->assertSee('alert-info')
            ->assertSee('Information')
            ->assertSee('Fallback notification')
            ->assertDontSee('alert-unknown');
    }

    public function test_non_dismissible_alert_has_no_close_button(): void
    {
        $view = $this->blade(
            '<x-ui.alert
                type="danger"
                title="Validation error"
                :dismissible="false"
            >
                Correct your input.
            </x-ui.alert>'
        );

        $view->assertSee('Validation error')
            ->assertSee('Correct your input.')
            ->assertDontSee(
                'data-dismiss="alert"',
                false
            )
            ->assertDontSee('alert-dismissible');
    }

    public function test_flash_messages_are_available_on_all_task_pages(): void
    {
        $task = $this->createSampleTask();

        $urls = [
            route('tasks.index'),
            route('tasks.create'),
            route('tasks.edit', $task),
        ];

        foreach ($urls as $url) {
            $this->withSession([
                'success' => 'Shared success notification',
            ])
                ->get($url)
                ->assertOk()
                ->assertSeeText(
                    'Shared success notification'
                )
                ->assertSee(
                    'data-alert-type="success"',
                    false
                );
        }
    }

    public function test_all_supported_session_notifications_are_rendered(): void
    {
        $this->withSession([
            'success' => 'Success notification example',
            'error' => 'Error notification example',
            'warning' => 'Warning notification example',
            'info' => 'Information notification example',
        ])
            ->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText('Success notification example')
            ->assertSeeText('Error notification example')
            ->assertSeeText('Warning notification example')
            ->assertSeeText('Information notification example')
            ->assertSee('data-alert-type="success"', false)
            ->assertSee('data-alert-type="danger"', false)
            ->assertSee('data-alert-type="warning"', false)
            ->assertSee('data-alert-type="info"', false);
    }

    public function test_success_notification_is_not_duplicated(): void
    {
        $message = 'Task created successfully.';

        $response = $this->withSession([
            'success' => $message,
        ])->get(route('tasks.index'));

        $response->assertOk()
            ->assertSeeText($message);

        $this->assertSame(
            1,
            substr_count(
                $response->getContent(),
                $message
            )
        );
    }

    public function test_flash_message_expires_after_redirected_request(): void
    {
        $this->post(route('tasks.store'), [
            'title' => 'Flash message test task',
            'description' => 'Testing message expiration',
            'status' => Task::STATUS_PENDING,
        ])
            ->assertRedirect(route('tasks.index'))
            ->assertSessionHas(
                'success',
                'Task created successfully.'
            );

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertSeeText(
                'Task created successfully.'
            );

        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertDontSeeText(
                'Task created successfully.'
            );
    }

    public function test_flash_notification_escapes_html_content(): void
    {
        $message = '<script>alert("notification")</script>';

        $response = $this->withSession([
            'success' => $message,
        ])->get(route('tasks.index'));

        $response->assertOk()
            ->assertSee(e($message), false)
            ->assertDontSee($message, false);
    }

    public function test_validation_summary_displays_multiple_errors(): void
    {
        $this->from(route('tasks.create'))
            ->post(route('tasks.store'), [
                'title' => '',
                'status' => 'invalid-status',
            ])
            ->assertRedirect(route('tasks.create'))
            ->assertSessionHasErrors([
                'title',
                'status',
            ]);

        $response = $this->get(route('tasks.create'));

        $response->assertOk()
            ->assertSee(
                'id="validationErrorSummary"',
                false
            )
            ->assertSee(
                'data-alert-type="danger"',
                false
            )
            ->assertSeeText(
                'Please correct the following errors:'
            )
            ->assertSeeText(
                'The title field is required.'
            )
            ->assertSeeText(
                'The selected status is invalid.'
            )
            ->assertSee('id="titleError"', false)
            ->assertSee('id="statusError"', false);

        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_pages_without_messages_do_not_render_empty_alerts(): void
    {
        $this->get(route('tasks.index'))
            ->assertOk()
            ->assertDontSee('data-app-alert', false);

        $this->get(route('tasks.create'))
            ->assertOk()
            ->assertDontSee('data-app-alert', false)
            ->assertDontSee(
                'id="validationErrorSummary"',
                false
            );
    }
}
