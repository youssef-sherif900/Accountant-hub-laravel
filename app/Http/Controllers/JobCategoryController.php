<?php

namespace App\Http\Controllers;

use App\Http\Resources\CategoryResource;
use App\Models\JobCategory;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class JobCategoryController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection(
            JobCategory::orderBy('name')->get()
        );
    }
}
