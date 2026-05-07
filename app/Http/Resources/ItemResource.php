<?php

namespace App\Http\Resources;

use App\Support\DateTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ItemResource extends JsonResource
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
            'type' => $this->type,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'location_text' => $this->location_text,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'status' => $this->status,
            'photo_url' => $this->photo_path ? Storage::url($this->photo_path) : null,
            'created_at' => DateTime::display($this->created_at),
            'author' => [
                'id' => $this->user?->id,
                'name' => $this->user?->name,
            ],
            'comments' => CommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
