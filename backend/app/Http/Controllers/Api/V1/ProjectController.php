<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Project::query()
            ->published()
            ->with('technologies')
            ->ordered();

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        return ProjectResource::collection($query->get());
    }

    public function featured(): AnonymousResourceCollection
    {
        $projects = Project::query()
            ->published()
            ->where('is_featured', true)
            ->with('technologies')
            ->ordered()
            ->get();

        return ProjectResource::collection($projects);
    }

    public function show(string $slug): ProjectResource
    {
        $project = Project::query()
            ->published()
            ->with('technologies')
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProjectResource($project);
    }
}

