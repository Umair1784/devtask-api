<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $pagination = $request->validate([
            'page' => ['sometimes', 'required', 'integer', 'min:1', 'max:2147483647'],
            'per_page' => ['sometimes', 'required', 'integer', 'min:1', 'max:100'],
        ]);

        $projects = Project::with('tasks')
            ->orderBy('id')
            ->paginate($pagination['per_page'] ?? 10)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function store(Request $request): JsonResponse
    {
        $project = Project::create($this->validateProject($request));

        return (new ProjectResource($project->refresh()->load('tasks')))
            ->response()
            ->setStatusCode(201)
            ->header('Location', route('projects.show', $project));
    }

    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project->load('tasks'));
    }

    public function update(Request $request, Project $project): ProjectResource
    {
        $project->update($this->validateProject($request));

        return new ProjectResource($project->refresh()->load('tasks'));
    }

    public function destroy(Project $project): Response
    {
        $project->delete();

        return response()->noContent();
    }

    private function validateProject(Request $request): array
    {
        $required = $request->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];

        $validated = $request->validate([
            'name' => [...$required, 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'status' => [...$required, 'in:pending,in_progress,completed'],
        ]);

        return $request->isMethod('PATCH') ? $validated : $validated + ['description' => null];
    }
}
