<?php

namespace Database\Seeders;

use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WordPressBlogMigrationSeeder extends Seeder
{
    /**
     * Remove all existing blogs and categories, then migrate all categories
     * and posts from the WordPress `adox_blog` database connection.
     */
    public function run(): void
    {
        $wp = DB::connection('adox_blog');
        $defaultAuthorId = User::query()->orderBy('id')->value('id');

        $this->command?->info('Clearing existing blogs and categories...');

        Schema::disableForeignKeyConstraints();
        try {
            DB::table('insight_category_relations')->truncate();
            DB::table('insight_role_relations')->truncate();
            DB::table('insight_industry_relations')->truncate();
            DB::table('insight_tag_relations')->truncate();
            DB::table('insights')->truncate();
            DB::table('insight_categories')->truncate();
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        // 1. Migrate WordPress Categories
        $this->command?->info('Migrating WordPress categories from adox_blog...');

        $wpCategories = $wp->table('term_taxonomy as tt')
            ->join('terms as t', 't.term_id', '=', 'tt.term_id')
            ->where('tt.taxonomy', 'category')
            ->select('tt.term_taxonomy_id', 't.term_id', 't.name', 't.slug', 'tt.description')
            ->orderBy('t.name')
            ->get();

        $categoryMap = [];
        $usedCategorySlugs = [];
        $sortOrder = 1;

        foreach ($wpCategories as $wpCat) {
            $baseSlug = $this->cleanSlug($wpCat->slug ?: $wpCat->name, 'category');
            $slug = $this->uniqueSlug($baseSlug, $usedCategorySlugs);

            $category = InsightCategory::create([
                'name'        => html_entity_decode($wpCat->name, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'slug'        => $slug,
                'description' => $wpCat->description ?: null,
                'sort_order'  => $sortOrder++,
                'is_featured' => false,
                'status'      => true,
            ]);

            $categoryMap[$wpCat->term_taxonomy_id] = $category->id;
        }

        $this->command?->info('Migrated ' . count($categoryMap) . ' categories.');

        // 2. Migrate WordPress Posts (publish + draft)
        $this->command?->info('Migrating WordPress posts from adox_blog...');

        $wpPosts = $wp->table('posts')
            ->where('post_type', 'post')
            ->whereIn('post_status', ['publish', 'draft'])
            ->orderBy('post_date', 'asc')
            ->get([
                'ID',
                'post_title',
                'post_name',
                'post_excerpt',
                'post_content',
                'post_status',
                'post_date',
                'post_modified',
            ]);

        $postIds = $wpPosts->pluck('ID')->all();

        // Preload Yoast SEO metadata in one query
        $seoMeta = [];
        if (!empty($postIds)) {
            $metaRows = $wp->table('postmeta')
                ->whereIn('post_id', $postIds)
                ->whereIn('meta_key', [
                    '_yoast_wpseo_title',
                    '_yoast_wpseo_metadesc',
                    '_yoast_wpseo_focuskw',
                    '_yoast_wpseo_canonical',
                ])
                ->get(['post_id', 'meta_key', 'meta_value']);

            foreach ($metaRows as $row) {
                $seoMeta[$row->post_id][$row->meta_key] = $row->meta_value;
            }
        }

        // Preload post -> category relationships in one query
        $postCategories = [];
        if (!empty($postIds)) {
            $relRows = $wp->table('term_relationships as tr')
                ->join('term_taxonomy as tt', 'tt.term_taxonomy_id', '=', 'tr.term_taxonomy_id')
                ->where('tt.taxonomy', 'category')
                ->whereIn('tr.object_id', $postIds)
                ->get(['tr.object_id', 'tr.term_taxonomy_id']);

            foreach ($relRows as $rel) {
                if (isset($categoryMap[$rel->term_taxonomy_id])) {
                    $postCategories[$rel->object_id][] = $categoryMap[$rel->term_taxonomy_id];
                }
            }
        }

        // Preload post -> featured image path (_thumbnail_id -> _wp_attached_file)
        $featuredImages = [];
        if (!empty($postIds)) {
            $thumbRows = $wp->table('postmeta as pm')
                ->join('postmeta as am', function ($join) {
                    $join->on('am.post_id', '=', 'pm.meta_value')
                        ->where('am.meta_key', '=', '_wp_attached_file');
                })
                ->where('pm.meta_key', '_thumbnail_id')
                ->whereIn('pm.post_id', $postIds)
                ->get(['pm.post_id', 'am.meta_value as file_path']);

            foreach ($thumbRows as $row) {
                $relative = ltrim((string) $row->file_path, '/');
                if ($relative !== '') {
                    $featuredImages[$row->post_id] = $relative;
                }
            }
        }

        $uploadBasePath = storage_path('app/public/insights/uploads');
        $insightsBasePath = storage_path('app/public/insights');
        $uploadsPrefix = is_dir($uploadBasePath) ? 'uploads/' : '';
        $publicUploadsUrl = rtrim(asset(Storage::url('insights/' . $uploadsPrefix)), '/') . '/';

        $usedPostSlugs = [];
        $migratedPosts = 0;
        $linkedImages = 0;
        $missingImages = 0;

        foreach ($wpPosts as $wpPost) {
            $title = html_entity_decode(trim($wpPost->post_title), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($title === '') {
                $title = 'Untitled Post ' . $wpPost->ID;
            }

            $baseSlug = $this->cleanSlug($wpPost->post_name ?: $title, 'post-' . $wpPost->ID);
            $slug = $this->uniqueSlug($baseSlug, $usedPostSlugs);

            $rawContent = (string) ($wpPost->post_content ?? '');
            $content = preg_replace(
                '#https?://[^\s"\'<>]+/wp-content/uploads/#i',
                $publicUploadsUrl,
                $rawContent
            ) ?? $rawContent;

            $excerpt = trim((string) ($wpPost->post_excerpt ?? ''));
            if ($excerpt === '') {
                $plainText = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/\[[^\]]*\]/', '', $content))));
                $excerpt = Str::limit($plainText, 220);
            }

            $featuredImage = null;
            if (!empty($featuredImages[$wpPost->ID])) {
                $wpPath = $featuredImages[$wpPost->ID];
                if (file_exists($uploadBasePath . '/' . $wpPath)) {
                    $featuredImage = 'uploads/' . $wpPath;
                    $linkedImages++;
                } elseif (file_exists($insightsBasePath . '/' . $wpPath)) {
                    $featuredImage = $wpPath;
                    $linkedImages++;
                } else {
                    $featuredImage = $uploadsPrefix . $wpPath;
                    $missingImages++;
                }
            }

            $wordCount = str_word_count(strip_tags($content));
            $readingMinutes = max(1, (int) ceil($wordCount / 200));

            $status = $wpPost->post_status === 'publish' ? 'published' : 'draft';
            $publishedAt = $this->validDate($wpPost->post_date);
            $updatedAt = $this->validDate($wpPost->post_modified) ?? $publishedAt ?? now();

            $meta = $seoMeta[$wpPost->ID] ?? [];

            $insight = Insight::create([
                'title'            => $title,
                'slug'             => $slug,
                'excerpt'          => $excerpt ?: null,
                'content'          => $content !== '' ? $content : ' ',
                'featured_image'   => $featuredImage,
                'content_type'     => 'Article',
                'reading_time'     => $readingMinutes . ' min read',
                'published_at'     => $status === 'published' ? ($publishedAt ?? now()) : null,
                'is_featured'      => false,
                'status'           => $status,
                'meta_title'       => !empty($meta['_yoast_wpseo_title']) ? $meta['_yoast_wpseo_title'] : null,
                'meta_description' => !empty($meta['_yoast_wpseo_metadesc']) ? $meta['_yoast_wpseo_metadesc'] : null,
                'meta_keywords'    => !empty($meta['_yoast_wpseo_focuskw']) ? $meta['_yoast_wpseo_focuskw'] : null,
                'canonical_url'    => !empty($meta['_yoast_wpseo_canonical']) ? $meta['_yoast_wpseo_canonical'] : null,
                'og_image'         => $featuredImage,
                'created_by'       => $defaultAuthorId,
                'created_at'       => $publishedAt ?? now(),
                'updated_at'       => $updatedAt,
            ]);

            if (!empty($postCategories[$wpPost->ID])) {
                $insight->categories()->sync(array_unique($postCategories[$wpPost->ID]));
            }

            $migratedPosts++;
        }

        $this->command?->info("Migrated {$migratedPosts} WordPress posts successfully.");
        $this->command?->info("Featured images linked: {$linkedImages} found on disk, {$missingImages} missing on disk.");
    }

    protected function cleanSlug(string $value, string $fallback): string
    {
        $slug = Str::slug(urldecode($value));

        return $slug !== '' ? $slug : Str::slug($fallback);
    }

    protected function uniqueSlug(string $baseSlug, array &$usedSlugs): string
    {
        $slug = $baseSlug;
        $counter = 2;

        while (isset($usedSlugs[$slug])) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $usedSlugs[$slug] = true;

        return $slug;
    }

    protected function validDate(?string $date): ?string
    {
        if (!$date || str_starts_with($date, '0000-00-00')) {
            return null;
        }

        return $date;
    }
}
