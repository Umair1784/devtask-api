<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $pagination = $request->validate([
            'page' => ['sometimes', 'required', 'integer', 'min:1', 'max:2147483647'],
            'per_page' => ['sometimes', 'required', 'integer', 'min:1', 'max:100'],
        ]);

        $tasks = Task::with('project')
            ->orderBy('id')
            ->paginate($pagination['per_page'] ?? 10)
            ->withQueryString();

        return TaskResource::collection($tasks);
    }

    public function store(Request $request): JsonResponse
    {
        $task = Task::create($this->validateTask($request));

        return (new TaskResource($task->refresh()->load('project')))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('tasks.show', $task));
    }

    public function show(Task $task): TaskResource
    {
        return new TaskResource($task->load('project'));
    }

    public function update(Request $request, Task $task): TaskResource
    {
        $task->update($this->validateTask($request));

        return new TaskResource($task->refresh()->load('project'));
    }

    public function destroy(Task $task): Response
    {
        $task->delete();

        return response()->noContent();
    }

    private function validateTask(Request $request): array
    {
        $required = $request->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        $validated = $request->validate([
            'project_id' => [...$required, 'integer', 'min:1', 'exists:projects,id'],
            'title' => [...$required, 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status' => [...$required, 'in:pending,in_progress,completed'],
        ]);

        return $request->isMethod('PATCH') ? $validated : $validated + ['description' => null];
    }
}
