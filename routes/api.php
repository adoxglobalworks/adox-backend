<?php

use App\Http\Controllers\Api\CareerApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\InsightApiController;
use App\Http\Controllers\Api\TagApiController;
use App\Http\Controllers\Api\V1\BlogCommentApiController;
use App\Http\Controllers\Api\V1\CareerApplicationApiController;
use App\Http\Controllers\Api\V1\EnquiryApiController;
use App\Http\Controllers\Api\V1\NewsletterApiController;
use App\Http\Controllers\Api\V1\PortfolioApiController;
use App\Http\Controllers\Api\V1\ServiceApiController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Adox Backend API Routes
|--------------------------------------------------------------------------
|
| API-driven backend strictly managing:
|   - Services
|   - Blogs (articles, categories, tags, moderated comments)
|   - Portfolios
|   - Careers (openings & applications)
|   - Public form submissions (enquiries, newsletter)
|
| All other page content is managed directly in the Adox Next.js codebase.
|
*/

// Root health check
Route::get('/', [WebController::class, 'index']);

// Versioned Adox API (/api/v1/*)
Route::prefix('v1')->name('api.v1.')->group(function () {
    // Health check
    Route::get('/', [WebController::class, 'index']);
    Route::get('health', [WebController::class, 'index']);

    // Services API (category-based)
    Route::get('service-categories', [ServiceApiController::class, 'categories'])->name('service-categories.index');
    Route::get('service-categories/{slug}', [ServiceApiController::class, 'showCategory'])->name('service-categories.show');
    Route::get('services', [ServiceApiController::class, 'index'])->name('services.index');
    Route::get('services/{slug}', [ServiceApiController::class, 'show'])->name('services.show');

    // Portfolios API (category-based)
    Route::get('portfolio-categories', [PortfolioApiController::class, 'categories'])->name('portfolio-categories.index');
    Route::get('portfolio-categories/{slug}', [PortfolioApiController::class, 'showCategory'])->name('portfolio-categories.show');
    Route::get('portfolios', [PortfolioApiController::class, 'index'])->name('portfolios.index');
    Route::get('portfolios/{slug}', [PortfolioApiController::class, 'show'])->name('portfolios.show');

    // Blogs API (backed by insights module)
    Route::get('blogs', [InsightApiController::class, 'index'])->name('blogs.index');
    Route::get('blogs/featured-topics', [InsightApiController::class, 'featuredTopics'])->name('blogs.featured-topics');
    Route::get('blogs/categories', [CategoryApiController::class, 'index'])->name('blogs.categories');
    Route::get('blog/categories', [CategoryApiController::class, 'index'])->name('blog.categories');
    Route::get('blogs/tags', [TagApiController::class, 'index'])->name('blogs.tags');
    Route::get('blogs/{slug}/comments', [BlogCommentApiController::class, 'index'])->name('blogs.comments.index');
    Route::get('blogs/{slug}', [InsightApiController::class, 'show'])->name('blogs.show');

    // Legacy /insights aliases for blogs
    Route::get('insights', [InsightApiController::class, 'index']);
    Route::get('insights/featured-topics', [InsightApiController::class, 'featuredTopics']);
    Route::get('insights/categories', [CategoryApiController::class, 'index']);
    Route::get('insights/tags', [TagApiController::class, 'index']);
    Route::get('insights/{slug}', [InsightApiController::class, 'show']);

    // Careers API
    Route::get('careers', [CareerApiController::class, 'index'])->name('careers.index');

    // Rate-limited public submission endpoints for Adox Next.js frontend
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('enquiries', [EnquiryApiController::class, 'store'])->name('enquiries.store');
        Route::post('newsletter/subscribe', [NewsletterApiController::class, 'subscribe'])->name('newsletter.subscribe');
        Route::post('blog-comments', [BlogCommentApiController::class, 'store'])->name('blog-comments.store');
        Route::post('career-applications', [CareerApplicationApiController::class, 'store'])->name('career-applications.store');
    });
});
