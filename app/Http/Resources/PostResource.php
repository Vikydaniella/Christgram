<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'content' => $this->content,
            'status' => $this->status,
            'posted_as_church' => $this->posted_as_church,
            'user' => new UserResource($this->whenLoaded('user')),
            'church' => new ChurchResource($this->whenLoaded('church')),
            'likes_count' => $this->whenCounted('likes'),
            'comments_count' => $this->whenCounted('comments'),
            'is_liked' => $this->when(auth()->check(), function() {
                return $this->isLikedBy(auth()->id());
            }),
            'created_at' => $this->created_at,
        ];
    }
}