<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitContactSubmissionRequest;
use App\Http\Resources\ContactResourceResource;
use App\Http\Resources\ContactInformationResource;
use App\Http\Resources\ContactInquiryTypeResource;
use App\Http\Resources\ContactJobTitleResource;
use App\Http\Resources\ContactIndustryResource;
use App\Http\Resources\ContactRevenueRangeResource;
use App\Http\Resources\ContactEmployeeRangeResource;
use App\Http\Resources\ContactCountryResource;
use App\Services\ContactService;
use App\Services\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactPageApiController extends Controller
{
    protected ContactService $contactService;
    protected PageService $pageService;

    public function __construct(ContactService $contactService, PageService $pageService)
    {
        $this->contactService = $contactService;
        $this->pageService = $pageService;
    }

    /**
     * Get Contact page contents and configurations.
     *
     * GET /api/contact-page
     */
    public function index(): JsonResponse
    {
        $page = $this->pageService->getPageDetails('contact-us');

        $hero = [];
        $cta = [];
        $cards = [];

        if ($page) {
            $heroSection = $page->sections->firstWhere('section_key', 'hero');
            if ($heroSection) {
                $bgField = $heroSection->contents->firstWhere('field_name', 'hero_background_image');
                $hero = [
                    'title'            => $heroSection->contents->firstWhere('field_name', 'hero_title')?->field_value,
                    'subtitle'         => $heroSection->contents->firstWhere('field_name', 'hero_subtitle')?->field_value,
                    'background_image' => $bgField?->field_value ? asset(\Illuminate\Support\Facades\Storage::url($bgField->field_value)) : null,
                ];
            }

            $ctaSection = $page->sections->firstWhere('section_key', 'cta');
            if ($ctaSection) {
                $cta = [
                    'section_label' => $ctaSection->contents->firstWhere('field_name', 'section_label')?->field_value,
                    'title'         => $ctaSection->contents->firstWhere('field_name', 'title')?->field_value,
                    'description'   => $ctaSection->contents->firstWhere('field_name', 'description')?->field_value,
                    'button_text'   => $ctaSection->contents->firstWhere('field_name', 'button_text')?->field_value,
                    'button_url'    => $ctaSection->contents->firstWhere('field_name', 'button_url')?->field_value,
                ];
            }

            $cardsSection = $page->sections->firstWhere('section_key', 'more_about_adox')
                ?? $page->sections->firstWhere('section_key', 'more_about_cri');
            if ($cardsSection) {
                foreach ($cardsSection->items as $item) {
                    $cards[] = [
                        'id'          => $item->id,
                        'title'       => $item->title,
                        'description' => $item->description,
                        'image_url'   => $item->image ? asset(\Illuminate\Support\Facades\Storage::url('pages/' . $item->image)) : null,
                        'button_text' => $item->button_text,
                        'button_url'  => $item->button_url,
                    ];
                }
            }
        }

        $inquiryTypes = $this->contactService->getActiveInquiryTypes();
        $resources = $this->contactService->getSidebarResources();
        $contactInfo = $this->contactService->getActiveContactInfo();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'hero'                => $hero,
                'inquiry_types'       => ContactInquiryTypeResource::collection($inquiryTypes),
                'resources'           => ContactResourceResource::collection($resources),
                'contact_information' => $contactInfo ? new ContactInformationResource($contactInfo) : (object)[],
                'more_about_adox'     => $cards,
                'more_about_cri'      => $cards,
                'cta'                 => $cta
            ]
        ]);
    }

    /**
     * Get active job titles.
     * GET /api/contact/job-titles
     */
    public function jobTitles(): JsonResponse
    {
        $data = $this->contactService->getActiveJobTitles();
        return response()->json([
            'status' => 'success',
            'data'   => ContactJobTitleResource::collection($data)
        ]);
    }

    /**
     * Get active industries.
     * GET /api/contact/industries
     */
    public function industries(): JsonResponse
    {
        $data = $this->contactService->getActiveIndustries();
        return response()->json([
            'status' => 'success',
            'data'   => ContactIndustryResource::collection($data)
        ]);
    }

    /**
     * Get active revenue ranges.
     * GET /api/contact/revenue-ranges
     */
    public function revenueRanges(): JsonResponse
    {
        $data = $this->contactService->getActiveRevenueRanges();
        return response()->json([
            'status' => 'success',
            'data'   => ContactRevenueRangeResource::collection($data)
        ]);
    }

    /**
     * Get active employee ranges.
     * GET /api/contact/employee-ranges
     */
    public function employeeRanges(): JsonResponse
    {
        $data = $this->contactService->getActiveEmployeeRanges();
        return response()->json([
            'status' => 'success',
            'data'   => ContactEmployeeRangeResource::collection($data)
        ]);
    }

    /**
     * Get active countries.
     * GET /api/contact/countries
     */
    public function countries(): JsonResponse
    {
        $data = $this->contactService->getActiveCountries();
        return response()->json([
            'status' => 'success',
            'data'   => ContactCountryResource::collection($data)
        ]);
    }

    /**
     * Get active inquiry types.
     * GET /api/contact/inquiry-types
     */
    public function inquiryTypes(): JsonResponse
    {
        $data = $this->contactService->getActiveInquiryTypes();
        return response()->json([
            'status' => 'success',
            'data'   => ContactInquiryTypeResource::collection($data)
        ]);
    }

    /**
     * Submit contact form inquiry.
     * POST /api/contact/submit
     */
    public function submit(SubmitContactSubmissionRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['ip_address'] = $request->ip();

        $submission = $this->contactService->submitInquiry($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Contact inquiry submitted successfully.',
            'data'    => [
                'id' => $submission->id
            ]
        ], 201);
    }
}
