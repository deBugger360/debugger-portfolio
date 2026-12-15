<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'description' => $this->description,
            'cover_image_url' => $this->cover_image_url,
            'project_url' => $this->project_url,
            'source_url' => $this->source_url,
            'category' => $this->category,
            'is_featured' => $this->is_featured,
            'sort_order' => $this->sort_order,
            'published_at' => $this->published_at?->toIso8601String(),
            'technologies' => TechnologyResource::collection($this->whenLoaded('technologies')),
        ];
    }
}

