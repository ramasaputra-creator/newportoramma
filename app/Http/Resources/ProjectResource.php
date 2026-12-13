<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'summary' => $this->summary,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'repository_url' => $this->repository_url,
            'thumbnail_url' => $this->thumbnail_url,
            'github_url' => $this->github_url,
            'demo_url' => $this->demo_url,
            'tech_stack' => $this->tech_stack,
            'is_published' => $this->is_published,
            'is_featured' => $this->is_featured,
            'is_deleted' => $this->trashed(),
            'skills' => SkillResource::collection($this->whenLoaded('skills')),
        ];
    }
}
