<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    /**
     * Transform the event into a consistent JSON structure.
     */
    public function toArray(Request $request): array
    {
        $registrationsCount = $this->registrations_count ?? 0;

        $remaining = max(
            $this->capacity - $registrationsCount,
            0
        );

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'venue' => $this->venue,
            'capacity' => $this->capacity,
            'status' => $this->status,
            'category' => $this->category,
            'registrations_count' => $registrationsCount,
            'remaining' => $remaining,
            'is_available' => $remaining > 0,
        ];
    }
}