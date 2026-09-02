<?php

namespace App\Services;

use App\Models\ContactInquiryType;
use App\Models\ContactJobTitle;
use App\Models\ContactIndustry;
use App\Models\ContactRevenueRange;
use App\Models\ContactEmployeeRange;
use App\Models\ContactCountry;
use App\Models\ContactResource;
use App\Models\ContactInformation;
use App\Models\ContactSubmission;
use App\Mail\ContactSubmissionReceived;
use App\Mail\ContactSubmissionAutoReply;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    /**
     * Get active inquiry types for dropdown list.
     */
    public function getActiveInquiryTypes()
    {
        return Cache::remember('contact_active_inquiry_types', now()->addHours(24), function () {
            return ContactInquiryType::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active job titles for dropdown list.
     */
    public function getActiveJobTitles()
    {
        return Cache::remember('contact_active_job_titles', now()->addHours(24), function () {
            return ContactJobTitle::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active industries for dropdown list.
     */
    public function getActiveIndustries()
    {
        return Cache::remember('contact_active_industries', now()->addHours(24), function () {
            return ContactIndustry::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active annual revenue ranges.
     */
    public function getActiveRevenueRanges()
    {
        return Cache::remember('contact_active_revenue_ranges', now()->addHours(24), function () {
            return ContactRevenueRange::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active employee ranges.
     */
    public function getActiveEmployeeRanges()
    {
        return Cache::remember('contact_active_employee_ranges', now()->addHours(24), function () {
            return ContactEmployeeRange::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active countries.
     */
    public function getActiveCountries()
    {
        return Cache::remember('contact_active_countries', now()->addHours(24), function () {
            return ContactCountry::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active resources sidebar.
     */
    public function getSidebarResources()
    {
        return Cache::remember('contact_sidebar_resources', now()->addHours(24), function () {
            return ContactResource::active()->orderBy('sort_order')->get();
        });
    }

    /**
     * Get active contact information.
     */
    public function getActiveContactInfo()
    {
        return Cache::remember('contact_active_info', now()->addHours(24), function () {
            return ContactInformation::active()->orderBy('sort_order')->first();
        });
    }

    /* CRUD Save Methods */

    public function saveInquiryType(array $data, ?ContactInquiryType $inquiryType = null): ContactInquiryType
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($inquiryType) {
            $inquiryType->update($data);
        } else {
            $inquiryType = ContactInquiryType::create($data);
        }
        $this->purgeContactCache();
        return $inquiryType;
    }

    public function saveJobTitle(array $data, ?ContactJobTitle $jobTitle = null): ContactJobTitle
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($jobTitle) {
            $jobTitle->update($data);
        } else {
            $jobTitle = ContactJobTitle::create($data);
        }
        $this->purgeContactCache();
        return $jobTitle;
    }

    public function saveIndustry(array $data, ?ContactIndustry $industry = null): ContactIndustry
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($industry) {
            $industry->update($data);
        } else {
            $industry = ContactIndustry::create($data);
        }
        $this->purgeContactCache();
        return $industry;
    }

    public function saveRevenueRange(array $data, ?ContactRevenueRange $range = null): ContactRevenueRange
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($range) {
            $range->update($data);
        } else {
            $range = ContactRevenueRange::create($data);
        }
        $this->purgeContactCache();
        return $range;
    }

    public function saveEmployeeRange(array $data, ?ContactEmployeeRange $range = null): ContactEmployeeRange
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($range) {
            $range->update($data);
        } else {
            $range = ContactEmployeeRange::create($data);
        }
        $this->purgeContactCache();
        return $range;
    }

    public function saveCountry(array $data, ?ContactCountry $country = null): ContactCountry
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($country) {
            $country->update($data);
        } else {
            $country = ContactCountry::create($data);
        }
        $this->purgeContactCache();
        return $country;
    }

    public function saveResource(array $data, ?ContactResource $resource = null): ContactResource
    {
        $data['status'] = (bool)($data['status'] ?? false);
        if ($resource) {
            $resource->update($data);
        } else {
            $resource = ContactResource::create($data);
        }
        $this->purgeContactCache();
        return $resource;
    }

    public function saveContactInfo(array $data, ?ContactInformation $info = null): ContactInformation
    {
        $data['status'] = (bool)($data['status'] ?? false);
        return DB::transaction(function () use ($data, $info) {
            if ($info) {
                $info->update($data);
            } else {
                $info = ContactInformation::create($data);
            }
            if ($info->status === true) {
                ContactInformation::where('id', '!=', $info->id)->update(['status' => false]);
            }
            $this->purgeContactCache();
            return $info;
        });
    }

    /* Submission Handling */

    public function submitInquiry(array $data): ContactSubmission
    {
        $data['status'] = 'New';
        $data['submitted_at'] = now();

        return DB::transaction(function () use ($data) {
            $submission = ContactSubmission::create($data);

            // Fetch related eager relationships for mail context
            $submission->load(['inquiryType', 'country', 'industry', 'annualRevenue', 'employeeRange']);

            // Send notification to Admin
            $adminEmail = config('mail.from.address', 'info@crisecure.com');
            try {
                Mail::to($adminEmail)->send(new ContactSubmissionReceived($submission));
            } catch (\Exception $e) {
                logger()->error('Failed to send admin contact email alert: ' . $e->getMessage());
            }

            // Send confirmation auto-reply to client
            try {
                Mail::to($submission->business_email)->send(new ContactSubmissionAutoReply($submission));
            } catch (\Exception $e) {
                logger()->error('Failed to send client auto-reply email: ' . $e->getMessage());
            }

            return $submission;
        });
    }

    public function updateSubmissionStatus(ContactSubmission $submission, string $status): void
    {
        $submission->update(['status' => $status]);
    }

    public function deleteSubmission(ContactSubmission $submission): void
    {
        $submission->delete();
    }

    /* Delete Helpers */

    public function deleteInquiryType(ContactInquiryType $inquiryType): void
    {
        $inquiryType->delete();
        $this->purgeContactCache();
    }

    public function deleteJobTitle(ContactJobTitle $jobTitle): void
    {
        $jobTitle->delete();
        $this->purgeContactCache();
    }

    public function deleteIndustry(ContactIndustry $industry): void
    {
        $industry->delete();
        $this->purgeContactCache();
    }

    public function deleteRevenueRange(ContactRevenueRange $range): void
    {
        $range->delete();
        $this->purgeContactCache();
    }

    public function deleteEmployeeRange(ContactEmployeeRange $range): void
    {
        $range->delete();
        $this->purgeContactCache();
    }

    public function deleteCountry(ContactCountry $country): void
    {
        $country->delete();
        $this->purgeContactCache();
    }

    public function deleteResource(ContactResource $resource): void
    {
        $resource->delete();
        $this->purgeContactCache();
    }

    public function deleteContactInfo(ContactInformation $info): void
    {
        $info->delete();
        $this->purgeContactCache();
    }

    /**
     * Purge all contact related cache values.
     */
    public function purgeContactCache(): void
    {
        Cache::flush();
    }
}
