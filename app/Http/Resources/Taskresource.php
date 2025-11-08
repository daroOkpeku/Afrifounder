<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class Taskresource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "title" => $this->title,
            "description" => $this->description,
            "status" => $this->status,
            'task_reference' => $this->reference,
            "email" => $this->user?->email ?? null,
            "name" => $this->user?->name ?? null,
            "user_reference" => $this->user?->reference
        ];
    }
}
