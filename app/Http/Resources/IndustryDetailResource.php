<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndustryDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $insightsBanner = $this->insights_banner;
        if ($insightsBanner && isset($insightsBanner['featured_image']) && $insightsBanner['featured_image']) {
            if (!filter_var($insightsBanner['featured_image'], FILTER_VALIDATE_URL) && !str_starts_with($insightsBanner['featured_image'], '/')) {
                $insightsBanner['featured_image'] = asset(\Illuminate\Support\Facades\Storage::url('industries/' . $insightsBanner['featured_image']));
            }
        }

        $leadershipMessage = $this->leadership_message;
        if ($leadershipMessage && isset($leadershipMessage['background_image']) && $leadershipMessage['background_image']) {
            if (!filter_var($leadershipMessage['background_image'], FILTER_VALIDATE_URL) && !str_starts_with($leadershipMessage['background_image'], '/')) {
                $leadershipMessage['background_image'] = asset(\Illuminate\Support\Facades\Storage::url('industries/' . $leadershipMessage['background_image']));
            }
        }

        return [
            'industry' => [
                'id'                 => $this->id,
                'name'               => $this->name,
                'slug'               => $this->slug,
                'description'        => $this->description,
                'short_description'  => $this->short_description,
                'main_heading'       => $this->main_heading,
                'featured_image'     => $this->image_url,
                'challenges'         => $this->challenges,
                'insights_banner'    => $insightsBanner,
                'solutions'          => $this->solutions,
                'leadership_message' => $leadershipMessage,
                'seo'            => [
                    'meta_title'       => $this->meta_title,
                    'meta_description' => $this->meta_description,
                    'meta_keywords'    => $this->meta_keywords,
                    'canonical_url' => $this->canonical_url,
                    'schema_json' => $this->schema_json
                ]
            ],
            // Return only attached published insights
            'related_insights' => $this->insights->map(function ($insight) {
                return [
                    'id'             => $insight->id,
                    'title'          => $insight->title,
                    'slug'           => $insight->slug,
                    'excerpt'        => $insight->excerpt,
                    'featured_image' => $insight->image_url,
                    'content_type'   => $insight->content_type,
                ];
            })
        ];
    }
}
