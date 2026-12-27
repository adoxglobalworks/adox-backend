<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeNewsletterRequest;
use App\Models\NewsletterSubscription;
use Illuminate\Http\JsonResponse;

class NewsletterApiController extends Controller
{
    /**
     * Subscribe an email address to the Adox newsletter.
     *
     * POST /api/v1/newsletter/subscribe
     */
    public function subscribe(SubscribeNewsletterRequest $request): JsonResponse
    {
        if ($request->filled('company_website')) {
            return response()->json([
                'status'  => 'success',
                'message' => 'You are subscribed to our newsletter.',
            ], 201);
        }

        $validated = $request->validated();
        $email = strtolower(trim($validated['email']));

        $subscription = NewsletterSubscription::where('email', $email)->first();

        if ($subscription) {
            if ($subscription->status !== 'subscribed') {
                $subscription->update([
                    'status'          => 'subscribed',
                    'source_page'     => $validated['page'] ?? $subscription->source_page,
                    'ip_address'      => $request->ip(),
                    'subscribed_at'   => now(),
                    'unsubscribed_at' => null,
                ]);
            }

            return response()->json([
                'status'  => 'success',
                'message' => 'You are subscribed to our newsletter.',
                'data'    => [
                    'id'              => $subscription->id,
                    'already_subscribed' => true,
                ],
            ], 200);
        }

        $subscription = NewsletterSubscription::create([
            'email'         => $email,
            'source_page'   => $validated['page'] ?? $request->headers->get('referer'),
            'status'        => 'subscribed',
            'ip_address'    => $request->ip(),
            'subscribed_at' => now(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'You are subscribed to our newsletter.',
            'data'    => [
                'id'                 => $subscription->id,
                'already_subscribed' => false,
            ],
        ], 201);
    }
}
