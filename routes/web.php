<?php

use App\Http\Controllers\Admin\ApplicationController;
use App\Http\Controllers\Admin\CategoryController as CareerCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\Insights\CategoryController as BlogCategoryController;
use App\Http\Controllers\Admin\Insights\InsightController as BlogController;
use App\Http\Controllers\Admin\Insights\TagController as BlogTagController;
use App\Http\Controllers\Admin\JobPostController;
use App\Http\Controllers\Admin\PortfolioCategoryController;
use App\Http\Controllers\Admin\PortfolioController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TwoFactorSettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Adox Admin Panel routes. Static pages are managed in Next.js; this panel
| manages API-driven Blogs, Careers, Services, Portfolios, and submissions.
|
*/

// Redirect root to admin dashboard (or login if unauthenticated)
Route::get('/', function () {
    return redirect()->route('admin.admin.dahboard');
});

// Admin Panel — requires authentication
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dahboard');

    // Services Management (category-based)
    Route::resource('service-categories', ServiceCategoryController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);

    // Portfolios Management (category-based)
    Route::resource('portfolio-categories', PortfolioCategoryController::class)->except(['show']);
    Route::resource('portfolios', PortfolioController::class)->except(['show']);

    // Careers Management
    Route::prefix('careers')->name('careers.')->group(function () {
        Route::resource('jobs', JobPostController::class)->except(['show']);
        Route::resource('categories', CareerCategoryController::class)->except(['show']);

        // Applications
        Route::get('applications', [ApplicationController::class, 'index'])->name('applications.index');
        Route::get('applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
        Route::patch('applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.status.update');
        Route::get('applications/{application}/download', [ApplicationController::class, 'downloadResume'])->name('applications.download');
        Route::delete('applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
    });

    // Blogs Management (backed by insights module)
    Route::prefix('insights')->name('insights.')->group(function () {
        Route::resource('categories', BlogCategoryController::class)->except(['create', 'show', 'edit']);
        Route::resource('tags', BlogTagController::class)->except(['create', 'show', 'edit']);
        Route::resource('articles', BlogController::class)->parameters([
            'articles' => 'insight',
        ]);
    });

    // Enquiries Management (/api/v1/enquiries)
    Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status.update');
    Route::delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

    // Account Security — Google Authenticator 2FA
    Route::prefix('two-factor')->name('two-factor.')->group(function () {
        Route::get('/', [TwoFactorSettingsController::class, 'show'])->name('show');
        Route::post('/enable', [TwoFactorSettingsController::class, 'enable'])->name('enable');
        Route::post('/confirm', [TwoFactorSettingsController::class, 'confirm'])->name('confirm');
        Route::post('/recovery-codes', [TwoFactorSettingsController::class, 'regenerateRecoveryCodes'])->name('recovery-codes');
        Route::delete('/', [TwoFactorSettingsController::class, 'disable'])->name('disable');
    });
});

require __DIR__.'/auth.php';
