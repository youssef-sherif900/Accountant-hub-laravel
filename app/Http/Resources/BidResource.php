<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BidResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'proposed_price' => (float) $this->proposed_price,
            'estimated_delivery_time' => $this->estimated_delivery_time,
            'cover_letter' => $this->cover_letter,
            'relevant_experience' => $this->relevant_experience,
            'submitted_at' => $this->created_at->diffForHumans(),
            'created_at' => $this->created_at->toIso8601String(),
            'job' => $this->whenLoaded('job', function () {
                return [
                    'id' => $this->job->id,
                    'title' => $this->job->title,
                    'slug' => $this->job->slug,
                    'company_name' => $this->job->company_name,
                    'status' => $this->job->status,
                ];
            }),
        ];
    }
}
