<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobDetailResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $bidPrices = $this->bids->pluck('proposed_price')->map(fn ($p) => (float) $p);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'company_name' => $this->company_name,
            'company_description' => $this->company_description,
            'company_location' => $this->company_location,
            'company_jobs_count' => $this->company_jobs_count ?? 0,
            'short_description' => $this->short_description,
            'full_description' => $this->full_description,
            'required_skills' => $this->required_skills ?? [],
            'budget_min' => (float) $this->budget_min,
            'budget_max' => (float) $this->budget_max,
            'expected_delivery_time' => $this->expected_delivery_time,
            'deadline' => $this->deadline->format('Y-m-d'),
            'deadline_human' => $this->deadline->diffForHumans(),
            'status' => $this->status,
            'posted_at' => $this->created_at->diffForHumans(),
            'bids_count' => $this->bids_count ?? $this->bids->count(),
            'bid_stats' => [
                'average' => $bidPrices->isNotEmpty() ? round($bidPrices->avg(), 2) : null,
                'lowest' => $bidPrices->isNotEmpty() ? $bidPrices->min() : null,
                'highest' => $bidPrices->isNotEmpty() ? $bidPrices->max() : null,
            ],
            'category' => new CategoryResource($this->whenLoaded('category')),
            'user_has_bid' => (bool) ($this->user_has_bid ?? false),
        ];
    }
}
