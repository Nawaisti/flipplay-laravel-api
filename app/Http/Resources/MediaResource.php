<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MediaResource extends JsonResource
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
            'type' => $this->type,
            'genre' => $this->genre,
            'release_year' => $this->release_year,
            'episodes' => $this->episodes,
            'duration' => $this->duration,
            'synopsis' => $this->synopsis,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'collected_by_users' => UserResource::collection($this->whenLoaded('users')),
        ];
    }
}
