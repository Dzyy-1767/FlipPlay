<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoryResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'title' => $this->title,
            'type' => $this->type,
            'aura' => $this->aura,
            'genres' => $this->genres,
            'episodes' => $this->episodes,
            'score' => $this->score,
            'synopsis' => $this->synopsis,
            'external_url' => $this->external_url,
            'poster_path' => $this->poster_path,
            'poster_original_name' => $this->poster_original_name,
            'poster_mime' => $this->poster_mime,
            'poster_size' => $this->poster_size,
            'attachment_path' => $this->attachment_path,
            'attachment_original_name' => $this->attachment_original_name,
            'attachment_mime' => $this->attachment_mime,
            'attachment_size' => $this->attachment_size,
            'poster_url' => $this->poster_url,
            'has_attachment' => $this->has_attachment,
            'attachment_download_url' => $this->attachment_download_url,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => UserResource::make($this->whenLoaded('user')),
            'collectors' => UserResource::collection($this->whenLoaded('collectors')),
        ];
    }
}
