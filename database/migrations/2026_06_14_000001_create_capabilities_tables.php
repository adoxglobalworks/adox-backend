<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Partners table
        if (!Schema::hasTable('partners')) {
            Schema::create('partners', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('logo');
                $table->timestamps();
            });
        }

        // 2. Capabilities table
        if (!Schema::hasTable('capabilities')) {
            Schema::create('capabilities', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('short_description')->nullable();
                $table->longText('overview')->nullable();
                
                $table->string('hero_title')->nullable();
                $table->string('hero_subtitle')->nullable();
                $table->string('hero_image')->nullable();
                $table->string('featured_image')->nullable();

                // SEO Tab Fields
                $table->string('seo_title')->nullable();
                $table->text('seo_description')->nullable();
                $table->text('seo_keywords')->nullable();
                $table->string('canonical_url')->nullable();
                $table->string('og_image')->nullable();
                $table->json('schema_json')->nullable();

                $table->boolean('status')->default(true);
                $table->integer('sort_order')->default(0);
                
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 3. Capability Challenges
        if (!Schema::hasTable('capability_challenges')) {
            Schema::create('capability_challenges', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->text('impact')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 4. Capability Features
        if (!Schema::hasTable('capability_features')) {
            Schema::create('capability_features', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 5. Capability Use Cases
        if (!Schema::hasTable('capability_use_cases')) {
            Schema::create('capability_use_cases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('title');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 6. Capability Use Case Items (Nested CRUD)
        if (!Schema::hasTable('capability_use_case_items')) {
            Schema::create('capability_use_case_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('use_case_id')->constrained('capability_use_cases')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 7. Capability Process Steps (Approach Tab)
        if (!Schema::hasTable('capability_process_steps')) {
            Schema::create('capability_process_steps', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('icon')->nullable();
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 8. Capability Benefits (Why Choose Us & Business Impact)
        if (!Schema::hasTable('capability_benefits')) {
            Schema::create('capability_benefits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('type'); // why_choose_us, business_impact
                $table->string('title');
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 9. Capability Content Blocks
        if (!Schema::hasTable('capability_content_blocks')) {
            Schema::create('capability_content_blocks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('section_key');
                $table->string('title');
                $table->text('content')->nullable();
                $table->string('image')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 10. Capability Quotes
        if (!Schema::hasTable('capability_quotes')) {
            Schema::create('capability_quotes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->text('quote');
                $table->string('author_name');
                $table->string('designation');
                $table->string('background_image')->nullable();
                $table->timestamps();
            });
        }

        // 11. Capability FAQs
        if (!Schema::hasTable('capability_faqs')) {
            Schema::create('capability_faqs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->string('question');
                $table->text('answer');
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 12. Capability Partners relation (Pivot)
        if (!Schema::hasTable('capability_partner_relations')) {
            Schema::create('capability_partner_relations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 13. Capability Insights relation (Pivot)
        if (!Schema::hasTable('capability_insight_relations')) {
            Schema::create('capability_insight_relations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('capability_id')->constrained('capabilities')->cascadeOnDelete();
                $table->foreignId('insight_id')->constrained('insights')->cascadeOnDelete();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('capability_insight_relations');
        Schema::dropIfExists('capability_partner_relations');
        Schema::dropIfExists('capability_faqs');
        Schema::dropIfExists('capability_quotes');
        Schema::dropIfExists('capability_content_blocks');
        Schema::dropIfExists('capability_benefits');
        Schema::dropIfExists('capability_process_steps');
        Schema::dropIfExists('capability_use_case_items');
        Schema::dropIfExists('capability_use_cases');
        Schema::dropIfExists('capability_features');
        Schema::dropIfExists('capability_challenges');
        Schema::dropIfExists('capabilities');
        Schema::dropIfExists('partners');
    }
};
