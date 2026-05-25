<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'company_name' => $this->company_name,
            'short_description' => $this->short_description,
            'budget_min' => (float) $this->budget_min,
            'budget_max' => (float) $this->budget_max,
            'deadline' => $this->deadline->format('Y-m-d'),
            'status' => $this->status,
            'posted_at' => $this->created_at->diffForHumans(),
            'bids_count' => $this->whenCounted('bids', $this->bids_count ?? 0),
            'category' => new CategoryResource($this->whenLoaded('category')),
        ];
    }
}
