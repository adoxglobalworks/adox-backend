<?php

use App\Http\Controllers\WebController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| RESTful API routes for the Next.js frontend application.
| All responses are JSON. Add resource routes below as the
| Next.js frontend grows.
|
| Base URL: /api/
|
*/

// Health check
Route::get('/', [WebController::class, 'index']);

// CMS Page API endpoint for frontend apps
Route::get('pages/{slug}', [\App\Http\Controllers\PageController::class, 'apiShow'])->name('api.pages.show');
Route::get('cms/home-page', [\App\Http\Controllers\PageController::class, 'homepageCms'])->name('api.cms.home-page');

// Insights API endpoints for Next.js
Route::get('insights', [\App\Http\Controllers\Api\InsightApiController::class, 'index']);
Route::get('insights/featured-topics', [\App\Http\Controllers\Api\InsightApiController::class, 'featuredTopics']);
Route::get('insights/categories', [\App\Http\Controllers\Api\CategoryApiController::class, 'index']);
Route::get('insights/industries', [\App\Http\Controllers\Api\IndustryApiController::class, 'filtersIndex']);
Route::get('insights/roles', [\App\Http\Controllers\Api\RoleApiController::class, 'index']);
Route::get('insights/tags', [\App\Http\Controllers\Api\TagApiController::class, 'index']);
Route::get('insights/{slug}', [\App\Http\Controllers\Api\InsightApiController::class, 'show']);

// News API endpoints for Next.js
Route::get('news', [\App\Http\Controllers\Api\NewsApiController::class, 'index']);
Route::get('news/categories', [\App\Http\Controllers\Api\NewsApiController::class, 'categories']);
Route::get('news/{slug}', [\App\Http\Controllers\Api\NewsApiController::class, 'show']);

// Industries frontend API endpoints for Next.js
Route::get('industries', [\App\Http\Controllers\Api\IndustryApiController::class, 'index']);
Route::get('industries/{slug}', [\App\Http\Controllers\Api\IndustryApiController::class, 'show']);

// Capabilities frontend API endpoints for Next.js
Route::get('capabilities', [\App\Http\Controllers\Api\CapabilityApiController::class, 'index']);
Route::get('capabilities/{slug}', [\App\Http\Controllers\Api\CapabilityApiController::class, 'show']);

// Careers frontend API endpoints for Next.js
Route::get('careers', [\App\Http\Controllers\Api\CareerApiController::class, 'index']);
Route::post('career-applications', [\App\Http\Controllers\Api\CareerApiController::class, 'apply']);

// Contact page API endpoints for Next.js
Route::get('contact-page', [\App\Http\Controllers\Api\ContactPageApiController::class, 'index']);
Route::get('contact/job-titles', [\App\Http\Controllers\Api\ContactPageApiController::class, 'jobTitles']);
Route::get('contact/industries', [\App\Http\Controllers\Api\ContactPageApiController::class, 'industries']);
Route::get('contact/revenue-ranges', [\App\Http\Controllers\Api\ContactPageApiController::class, 'revenueRanges']);
Route::get('contact/employee-ranges', [\App\Http\Controllers\Api\ContactPageApiController::class, 'employeeRanges']);
Route::get('contact/countries', [\App\Http\Controllers\Api\ContactPageApiController::class, 'countries']);
Route::get('contact/inquiry-types', [\App\Http\Controllers\Api\ContactPageApiController::class, 'inquiryTypes']);
Route::post('contact/submit', [\App\Http\Controllers\Api\ContactPageApiController::class, 'submit']);

// Homepage frontend API endpoints for Next.js
Route::get('homepage/hero-slides', [\App\Http\Controllers\Api\HeroSlideApiController::class, 'index']);

// -----------------------------------------------------------------------
// Future resource routes — uncomment and expand as needed
// -----------------------------------------------------------------------

/*
| Example structure:
|
| Route::apiResource('posts', PostController::class);
| Route::apiResource('categories', CategoryController::class);
| Route::apiResource('products', ProductController::class);
|
| Protected routes (requires Sanctum token):
|
| Route::middleware('auth:sanctum')->group(function () {
|     Route::get('/user', function (Request $request) {
|         return $request->user();
|     });
| });
|
*/
