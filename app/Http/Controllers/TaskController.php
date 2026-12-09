<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    
    /**
     * Display a listing of the tasks.
     */
    public function index(): JsonResponse
    {
        $tasks = Task::query()
            ->orderBy('position', 'asc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'message' => 'Tasks retrieved successfully.',
            'count' => $tasks->count(),
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate the incoming request.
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

        // Create the task within a database transaction.
        $task = DB::transaction(function () use ($validated) {
            // Determine the next available task position.
            $nextPosition = (Task::max('position') ?? 0) + 1;

            // Insert the new task into the database.
            return Task::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'position' => $nextPosition,
            ]);
        });

        // Return the newly created task.
        return response()->json([
            'message' => 'Task created successfully.',
            'task' => $task,
        ], 201);
    }
    
    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task): JsonResponse
    {
        return response()->json([
            'message' => 'Task retrieved successfully.',
            'task' => $task,
        ]);
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        // Validate the incoming request.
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

        // Update the existing task.
        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        // Reload the updated task from the database.
        $task->refresh();

        // Return the updated task.
        return response()->json([
            'message' => 'Task updated successfully.',
            'task' => $task,
        ]);
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        // Delete the specified task from the database.
        $task->delete();

        // Return a successful deletion response.
        return response()->json([
            'message' => 'Task deleted successfully.',
        ]);
    }
}
