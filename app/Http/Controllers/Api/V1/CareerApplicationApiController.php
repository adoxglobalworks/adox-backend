<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitAdoxCareerApplicationRequest;
use App\Services\CareerService;
use Illuminate\Http\JsonResponse;

class CareerApplicationApiController extends Controller
{
    public function __construct(
        protected CareerService $careerService
    ) {}

    /**
     * Submit a job application using the Adox frontend form schema.
     *
     * POST /api/v1/career-applications
     */
    public function store(SubmitAdoxCareerApplicationRequest $request): JsonResponse
    {
        if ($request->filled('company_website')) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Application submitted successfully.',
            ], 201);
        }

        $validated = $request->validated();

        $application = $this->careerService->submitApplication([
            'career_id'     => $validated['career_id'] ?? null,
            'role'          => $validated['role'],
            'experience'    => $validated['experience'] ?? null,
            'full_name'     => $validated['name'],
            'email'         => $validated['email'],
            'phone'         => $validated['phone'],
            'resume'        => $request->file('cv'),
            'cover_letter'  => $validated['message'] ?? null,
            'portfolio_url' => $validated['portfolio'] ?? null,
            'consent_given' => true,
            'source'        => 'adox-frontend',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Application submitted successfully. We reply within five working days.',
            'data'    => [
                'id' => $application->id,
            ],
        ], 201);
    }
}
