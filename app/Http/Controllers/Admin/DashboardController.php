<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\BlogComment;
use App\Models\Career;
use App\Models\CareerApplication;
use App\Models\Enquiry;
use App\Models\Insight;
use App\Models\NewsletterSubscription;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Support\Facades\Schema;

class DashboardController extends BaseController
{
    /**
     * Display the Adox admin dashboard.
     */
    public function index()
    {
        $this->seoInfo('Dashboard', 'Adox Admin Panel');

        $stats = [
            'services'         => Schema::hasTable('services') ? Service::count() : 0,
            'blogs'            => Schema::hasTable('insights') ? Insight::count() : 0,
            'portfolios'       => Schema::hasTable('portfolios') ? Portfolio::count() : 0,
            'open_jobs'        => Schema::hasTable('careers') ? Career::where('status', 'Published')->count() : 0,
            'enquiries'        => Schema::hasTable('enquiries') ? Enquiry::count() : 0,
            'applications'     => Schema::hasTable('career_applications') ? CareerApplication::count() : 0,
            'subscribers'      => Schema::hasTable('newsletter_subscriptions') ? NewsletterSubscription::where('status', 'subscribed')->count() : 0,
            'pending_comments' => Schema::hasTable('blog_comments') ? BlogComment::where('status', 'pending')->count() : 0,
        ];

        $recentEnquiries = Schema::hasTable('enquiries')
            ? Enquiry::query()->orderByDesc('submitted_at')->orderByDesc('created_at')->limit(5)->get()
            : collect();

        return view('admin.dashboard', [
            'user'            => auth()->user(),
            'stats'           => $stats,
            'recentEnquiries' => $recentEnquiries,
        ]);
    }
}
