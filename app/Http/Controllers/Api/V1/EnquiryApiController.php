<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitEnquiryRequest;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class EnquiryApiController extends Controller
{
    /**
     * Store a consultation or contact enquiry from the Adox frontend.
     *
     * POST /api/v1/enquiries
     */
    public function store(SubmitEnquiryRequest $request): JsonResponse
    {
        if ($request->filled('company_website')) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Enquiry received successfully.',
            ], 201);
        }

        $validated = $request->validated();

        $enquiry = DB::transaction(function () use ($validated, $request) {
            return Enquiry::create([
                'name'         => $validated['name'],
                'email'        => $validated['email'],
                'phone'        => $validated['phone'],
                'service'      => $validated['service'] ?? null,
                'message'      => $validated['message'] ?? null,
                'source_page'  => $validated['page'] ?? $request->headers->get('referer'),
                'ip_address'   => $request->ip(),
                'status'       => 'new',
                'submitted_at' => now(),
            ]);
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Thank you for your enquiry. Our team will get back to you within 1 working day.',
            'data'    => [
                'id' => $enquiry->id,
            ],
        ], 201);
    }
}
