<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HeroSlideResource;
use App\Models\HeroSlide;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class HeroSlideApiController extends Controller
{
    /**
     * Get active hero slides for the Next.js homepage.
     * 
     * GET /api/homepage/hero-slides
     */
    public function index(): JsonResponse
    {
        $slides = Cache::remember('homepage_hero_slides', now()->addHours(24), function () {
            return HeroSlide::active()->ordered()->get();
        });

        return response()->json([
            'success' => true,
            'data'    => HeroSlideResource::collection($slides),
        ]);
    }
}
