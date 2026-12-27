<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitBlogCommentRequest;
use App\Models\BlogComment;
use App\Models\Insight;
use Illuminate\Http\JsonResponse;

class BlogCommentApiController extends Controller
{
    /**
     * List approved comments for a blog article slug.
     *
     * GET /api/v1/blogs/{slug}/comments
     */
    public function index(string $slug): JsonResponse
    {
        $comments = BlogComment::approved()
            ->where('blog_slug', $slug)
            ->orderByDesc('created_at')
            ->get(['id', 'blog_slug', 'name', 'comment', 'created_at']);

        return response()->json([
            'status' => 'success',
            'data'   => $comments,
        ]);
    }

    /**
     * Submit a blog comment for moderation.
     *
     * POST /api/v1/blog-comments
     */
    public function store(SubmitBlogCommentRequest $request): JsonResponse
    {
        if ($request->filled('company_website')) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Comment submitted and pending review.',
            ], 201);
        }

        $validated = $request->validated();
        $insightId = $validated['insight_id'] ?? null;

        if (!$insightId && !empty($validated['blog_slug'])) {
            $insightId = Insight::where('slug', $validated['blog_slug'])->value('id');
        }

        $comment = BlogComment::create([
            'insight_id' => $insightId,
            'blog_slug'  => $validated['blog_slug'] ?? null,
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'comment'    => $validated['comment'],
            'status'     => 'pending',
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Thank you. Your comment has been submitted and will appear once reviewed.',
            'data'    => [
                'id'     => $comment->id,
                'status' => $comment->status,
            ],
        ], 201);
    }
}
