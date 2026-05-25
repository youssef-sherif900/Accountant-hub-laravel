<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBidRequest;
use App\Http\Resources\BidResource;
use App\Models\Bid;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BidController extends Controller
{
    public function store(StoreBidRequest $request, int $id): BidResource|JsonResponse
    {
        $job = Job::find($id);

        if (! $job) {
            return response()->json(['message' => 'Job not found.'], 404);
        }

        if (! $job->isOpen()) {
            return response()->json(['message' => 'This job is no longer accepting bids.'], 403);
        }

        if ($job->bids()->where('user_id', $request->user()->id)->exists()) {
            return response()->json(['message' => 'You have already submitted a bid for this job.'], 409);
        }

        $bid = Bid::create([
            'user_id' => $request->user()->id,
            'job_id' => $job->id,
            ...$request->validated(),
        ]);

        $bid->load('job');

        return (new BidResource($bid))->response()->setStatusCode(201);
    }

    public function myBids(Request $request): AnonymousResourceCollection
    {
        $query = Bid::query()
            ->with('job')
            ->where('user_id', $request->user()->id);

        if ($status = $request->query('status')) {
            $query->whereHas('job', fn ($q) => $q->where('status', $status));
        }

        match ($request->query('sort', 'newest')) {
            'amount_high' => $query->orderByDesc('proposed_price'),
            'amount_low' => $query->orderBy('proposed_price'),
            default => $query->latest(),
        };

        $perPage = min((int) $request->query('per_page', 10), 50);

        return BidResource::collection($query->paginate($perPage));
    }

    public function hasBid(Request $request, int $id): JsonResponse
    {
        $exists = Bid::where('user_id', $request->user()->id)
            ->where('job_id', $id)
            ->exists();

        return response()->json(['has_bid' => $exists]);
    }

    public function summary(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $total = Bid::where('user_id', $userId)->count();
        $active = Bid::where('user_id', $userId)
            ->whereHas('job', fn ($q) => $q->where('status', 'open'))
            ->count();

        return response()->json([
            'total' => $total,
            'active' => $active,
            'won' => 0,
        ]);
    }
}
