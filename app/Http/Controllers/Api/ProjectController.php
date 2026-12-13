<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ProjectController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ProjectResource::collection(
            Project::query()->where('is_published', true)->with('skills')->latest()->get()
        );
    }

    public function adminIndex(): AnonymousResourceCollection
    {
        return ProjectResource::collection(Project::withTrashed()->with('skills')->latest()->get());
    }

    public function store(StoreProjectRequest $request): ProjectResource
    {
        $data = $request->validated();
        $skillIds = $data['skills'] ?? null;
        unset($data['skills']);
        $data['category'] ??= 'Web Development';
        $data['summary'] ??= Str::limit(strip_tags($data['description']), 255);
        $project = Project::create($data + ['is_published' => false]);

        if ($skillIds !== null) {
            $project->skills()->sync($skillIds);
        }

        return new ProjectResource($project->load('skills'));
    }

    public function show(Project $project): ProjectResource
    {
        abort_unless($project->is_published, Response::HTTP_NOT_FOUND);

        return new ProjectResource($project->load('skills'));
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $data = $request->validated();
        $skillIds = $data['skills'] ?? null;
        unset($data['skills']);
        if (array_key_exists('image_url', $data)) {
            $data['thumbnail_url'] = $data['image_url'];
        }
        if (array_key_exists('repository_url', $data) && ! array_key_exists('github_url', $data)) {
            $data['github_url'] = $data['repository_url'];
        }
        $project->update($data);

        if ($skillIds !== null) {
            $project->skills()->sync($skillIds);
        }

        return new ProjectResource($project->refresh()->load('skills'));
    }

    public function destroy(Project $project): Response
    {
        $project->delete();

        return response()->noContent();
    }

    public function restore(int $projectId): ProjectResource
    {
        $project = Project::withTrashed()->findOrFail($projectId);
        $project->restore();

        return new ProjectResource($project->refresh()->load('skills'));
    }
}
