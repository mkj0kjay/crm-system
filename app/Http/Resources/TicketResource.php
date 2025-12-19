<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
            'created_at' => $this->created_at->toIso8601String(),
            'responded_at' => $this->responded_at?->toIso8601String(),
            'customer' => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'email' => $this->customer->email,
                'phone' => $this->customer->phone,
            ],
            'manager' => $this->when($this->manager, fn() => [
                'id' => $this->manager->id,
                'name' => $this->manager->name,
            ]),
            'attachments' => $this->media->map(fn($media) => [
                'id' => $media->id,
                'name' => $media->file_name,
                'size' => $media->size,
                'url' => $media->getUrl(),
            ]),
        ];
    }
}
