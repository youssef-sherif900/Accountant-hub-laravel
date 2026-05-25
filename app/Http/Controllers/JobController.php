<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobFilterRequest;
use App\Http\Resources\JobDetailResource;
use App\Http\Resources\JobResource;
use App\Models\Job;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Laravel\Sanctum\PersonalAccessToken;

class JobController extends Controller
{
    public function index(JobFilterRequest $request): AnonymousResourceCollection
    {
        $query = Job::query()
            ->with('category')
            ->withCount('bids');

        if ($search = $request->validated('search')) {
            $query->where('title', 'like', '%'.$search.'%');
        }

        if ($category = $request->validated('category')) {
            $query->where('category_id', $category);
        }

        if ($budgetMin = $request->validated('budget_min')) {
            $query->where('budget_max', '>=', $budgetMin);
        }

        if ($budgetMax = $request->validated('budget_max')) {
            $query->where('budget_min', '<=', $budgetMax);
        }

        if ($status = $request->validated('status')) {
            $query->where('status', $status);
        }

        match ($request->validated('sort', 'newest')) {
            'oldest' => $query->oldest(),
            'budget_high' => $query->orderByDesc('budget_max'),
            'budget_low' => $query->orderBy('budget_min'),
            default => $query->latest(),
        };

        $perPage = $request->validated('per_page', 12);

        return JobResource::collection(
            $query->paginate($perPage)->withQueryString()
        );
    }

    public function show(Request $request, string $slug): JobDetailResource|JsonResponse
    {
        $job = Job::query()
            ->with(['category', 'bids'])
            ->withCount('bids')
            ->where('slug', $slug)
            ->first();

        if (! $job) {
            return response()->json(['message' => 'Job not found.'], 404);
        }

        $job->company_jobs_count = Job::where('company_name', $job->company_name)->count();

        $user = $request->user('sanctum');
        if (! $user && $token = $request->bearerToken()) {
            $user = PersonalAccessToken::findToken($token)?->tokenable;
        }

        if ($user) {
            $job->user_has_bid = $job->bids()->where('user_id', $user->id)->exists();
        }

        return new JobDetailResource($job);
    }
}
