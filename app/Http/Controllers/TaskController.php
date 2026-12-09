<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks.
     */
    public function index(Request $request): JsonResponse|View
    {
        $tasks = Task::query()
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tasks retrieved successfully.',
                'count' => $tasks->count(),
                'tasks' => $tasks,
            ]);
        }

        $statistics = [
            'total' => $tasks->count(),
            'pending' => $tasks
                ->where('status', Task::STATUS_PENDING)
                ->count(),
            'completed' => $tasks
                ->where('status', Task::STATUS_COMPLETED)
                ->count(),
        ];

        return view('tasks.index', [
            'tasks' => $tasks,
            'statistics' => $statistics,
        ]);
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in([
                    Task::STATUS_PENDING,
                    Task::STATUS_COMPLETED,
                ]),
            ],
        ]);

        $task = DB::transaction(function () use ($validated) {
            $nextPosition = (Task::max('position') ?? 0) + 1;

            return Task::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'position' => $nextPosition,
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Task created successfully.',
                'task' => $task,
            ], 201);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Request $request, Task $task): JsonResponse|View
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Task retrieved successfully.',
                'task' => $task,
            ]);
        }

        return view('tasks.edit', [
            'task' => $task,
        ]);
    }

    /**
     * Update the specified task in storage.
     */
    public function update(
        Request $request,
        Task $task
    ): JsonResponse|RedirectResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in([
                    Task::STATUS_PENDING,
                    Task::STATUS_COMPLETED,
                ]),
            ],
        ]);

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        $task->refresh();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Task updated successfully.',
                'task' => $task,
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(
        Request $request,
        Task $task
    ): JsonResponse|RedirectResponse {
        $task->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Task deleted successfully.',
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
