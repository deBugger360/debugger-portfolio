<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'author_name' => $this->author_name,
            'author_role' => $this->author_role,
            'organization' => $this->organization,
            'content' => $this->content,
            'avatar_url' => $this->avatar_url,
            'sort_order' => $this->sort_order,
        ];
    }
}

