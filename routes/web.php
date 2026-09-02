<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Admin panel routes only. The public-facing frontend is handled by
| the Next.js application consuming the API (routes/api.php).
|
*/
use Illuminate\Support\Facades\Http;

Route::post('/test-report-server', function () {

    $response = Http::withHeaders([
        'X-API-KEY' => env('REPORT_SERVER_API_KEY')
    ])->get(
        env('REPORT_SERVER_URL') . '/api/health'
    );

    return response()->json([
        'status' => $response->status(),
        'successful' => $response->successful(),
        'headers' => $response->headers(),
        'body' => $response->json()
    ]);
});
Route::get('/employee-report', function () {

    $response = Http::timeout(120)
        ->withHeaders([
            'X-API-KEY' => env('REPORT_SERVER_API_KEY')
        ])
        ->post(
            env('REPORT_SERVER_URL') . '/api/reports/generate',
            [
                'reportName' => 'EmployeeReportParameter',
                'format' => 'PDF',
                'parameters' => [
                    'department' => 'IT',
                    'join_id' =>255
                ]
            ]
        );

    if (!$response->successful()) {
        abort($response->status(), $response->body());
    }

    return response($response->body())
        ->header('Content-Type', 'application/pdf')
        ->header(
            'Content-Disposition',
            'inline; filename="EmployeeReport.pdf"'
        )
        ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
});
// Redirect root to admin dashboard (or login if unauthenticated)
Route::get('/', function () {
//    dd(Hash::make('CriApi#2026'));
    return redirect()->route('admin.admin.dahboard');
});

// Admin Panel — requires authentication
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('admin.dahboard');

    // CMS Pages management
    Route::get('pages', [\App\Http\Controllers\Admin\PageController::class, 'index'])->name('pages.index');
    Route::get('pages/{page}/edit', [\App\Http\Controllers\Admin\PageController::class, 'edit'])->name('pages.edit');
    Route::put('pages/{page}/sections/{section}', [\App\Http\Controllers\Admin\PageController::class, 'updateSection'])->name('pages.sections.update');
    Route::put('pages/{page}/seo', [\App\Http\Controllers\Admin\PageController::class, 'updateSeo'])->name('pages.seo.update');

    // CMS Capabilities management
    Route::post('capabilities/{capability}/clone', [\App\Http\Controllers\Admin\CapabilityController::class, 'clone'])->name('capabilities.clone');
    Route::resource('capabilities', \App\Http\Controllers\Admin\CapabilityController::class);

    // CMS Hero Slides management
    Route::post('hero-slides/reorder', [\App\Http\Controllers\Admin\HeroSlideController::class, 'updateSort'])->name('hero-slides.reorder');
    Route::patch('hero-slides/{hero_slide}/toggle-status', [\App\Http\Controllers\Admin\HeroSlideController::class, 'toggleStatus'])->name('hero-slides.toggle-status');
    Route::resource('hero-slides', \App\Http\Controllers\Admin\HeroSlideController::class)->except(['show']);

    // CMS Careers management
    Route::prefix('careers')->name('careers.')->group(function () {
        Route::resource('jobs', \App\Http\Controllers\Admin\JobPostController::class)->except(['show']);
        Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
        Route::resource('resources', \App\Http\Controllers\Admin\ResourceController::class)->except(['show']);
        Route::resource('contacts', \App\Http\Controllers\Admin\ContactInfoController::class)->except(['show']);
        Route::resource('banners', \App\Http\Controllers\Admin\CareerBannerController::class)->except(['show']);
        Route::delete('gallery/{slide}', [\App\Http\Controllers\Admin\CareerBannerController::class, 'destroySlide'])->name('banners.gallery.destroy');
        
        // Applications
        Route::get('applications', [\App\Http\Controllers\Admin\ApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [\App\Http\Controllers\Admin\ApplicationController::class, 'show'])->name('applications.show');
        Route::patch('applications/{application}/status', [\App\Http\Controllers\Admin\ApplicationController::class, 'updateStatus'])->name('applications.status.update');
        Route::get('applications/{application}/download', [\App\Http\Controllers\Admin\ApplicationController::class, 'downloadResume'])->name('applications.download');
        Route::delete('applications/{application}', [\App\Http\Controllers\Admin\ApplicationController::class, 'destroy'])->name('applications.destroy');
    });

    // CMS Contact Page management
    Route::prefix('contact')->name('contact.')->group(function () {
        Route::resource('inquiry-types', \App\Http\Controllers\Admin\Contact\InquiryTypeController::class)->except(['show']);
        Route::resource('job-titles', \App\Http\Controllers\Admin\Contact\JobTitleController::class)->except(['show']);
        Route::resource('industries', \App\Http\Controllers\Admin\Contact\IndustryController::class)->except(['show']);
        Route::resource('revenue-ranges', \App\Http\Controllers\Admin\Contact\RevenueRangeController::class)->except(['show']);
        Route::resource('employee-ranges', \App\Http\Controllers\Admin\Contact\EmployeeRangeController::class)->except(['show']);
        Route::resource('countries', \App\Http\Controllers\Admin\Contact\CountryController::class)->except(['show']);
        Route::resource('resources', \App\Http\Controllers\Admin\Contact\ResourceController::class)->except(['show']);
        Route::resource('details', \App\Http\Controllers\Admin\Contact\ContactInfoController::class)->except(['show']);
        
        // Submissions
        Route::get('submissions', [\App\Http\Controllers\Admin\Contact\SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('submissions/{submission}', [\App\Http\Controllers\Admin\Contact\SubmissionController::class, 'show'])->name('submissions.show');
        Route::patch('submissions/{submission}/status', [\App\Http\Controllers\Admin\Contact\SubmissionController::class, 'updateStatus'])->name('submissions.status.update');
        Route::get('submissions/export', [\App\Http\Controllers\Admin\Contact\SubmissionController::class, 'export'])->name('submissions.export');
        Route::delete('submissions/{submission}', [\App\Http\Controllers\Admin\Contact\SubmissionController::class, 'destroy'])->name('submissions.destroy');
    });

    // Repeatable Items management
    Route::post('sections/{section}/items', [\App\Http\Controllers\Admin\PageSectionItemController::class, 'store'])->name('sections.items.store');
    Route::post('items/reorder', [\App\Http\Controllers\Admin\PageSectionItemController::class, 'reorder'])->name('items.reorder');
    Route::put('items/{item}', [\App\Http\Controllers\Admin\PageSectionItemController::class, 'update'])->name('items.update');
    Route::delete('items/{item}', [\App\Http\Controllers\Admin\PageSectionItemController::class, 'destroy'])->name('items.destroy');

    // FAQ management
    Route::post('pages/{page}/faqs', [\App\Http\Controllers\Admin\FaqController::class, 'store'])->name('faqs.store');
    Route::post('faqs/reorder', [\App\Http\Controllers\Admin\FaqController::class, 'reorder'])->name('faqs.reorder');
    Route::put('faqs/{faq}', [\App\Http\Controllers\Admin\FaqController::class, 'update'])->name('faqs.update');
    Route::delete('faqs/{faq}', [\App\Http\Controllers\Admin\FaqController::class, 'destroy'])->name('faqs.destroy');

    // Insights Management CRUD
    Route::prefix('insights')->name('insights.')->group(function () {
        Route::resource('categories', \App\Http\Controllers\Admin\Insights\CategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('roles', \App\Http\Controllers\Admin\Insights\RoleController::class)->except(['create', 'show', 'edit']);
        Route::resource('industries', \App\Http\Controllers\Admin\Insights\IndustryController::class);
        Route::resource('tags', \App\Http\Controllers\Admin\Insights\TagController::class)->except(['create', 'show', 'edit']);
        Route::resource('articles', \App\Http\Controllers\Admin\Insights\InsightController::class)->parameters([
            'articles' => 'insight'
        ]);
    });

});

require __DIR__.'/auth.php';
