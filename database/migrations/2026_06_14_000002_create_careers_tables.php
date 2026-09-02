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
        // 1. Career Categories
        if (!Schema::hasTable('career_categories')) {
            Schema::create('career_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 2. Careers (Job Posts)
        if (!Schema::hasTable('careers')) {
            Schema::create('careers', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->text('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->string('location')->nullable();
                $table->string('working_style')->nullable();
                
                $table->foreignId('category_id')->constrained('career_categories')->cascadeOnDelete();
                
                $table->string('language')->nullable();
                $table->string('employment_type')->nullable();
                $table->string('department')->nullable();
                $table->string('experience_required')->nullable();
                $table->string('salary_range')->nullable();
                $table->string('application_button_text')->default('Apply Now');
                $table->string('featured_image')->nullable();
                $table->timestamp('published_at')->nullable();
                
                $table->string('status')->default('Draft'); // Draft, Published, Archived
                $table->integer('sort_order')->default(0);
                
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 3. Career Resources
        if (!Schema::hasTable('career_resources')) {
            Schema::create('career_resources', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('button_text')->nullable();
                $table->string('button_url')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 4. Career Contact Information
        if (!Schema::hasTable('career_contact_information')) {
            Schema::create('career_contact_information', function (Blueprint $table) {
                $table->id();
                $table->string('office_name');
                $table->text('address')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->text('map_url')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 5. Career Banners (Promo Banner)
        if (!Schema::hasTable('career_banners')) {
            Schema::create('career_banners', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->text('description')->nullable();
                $table->string('featured_image')->nullable();
                
                $table->string('stat_1_title')->nullable();
                $table->string('stat_1_value')->nullable();
                $table->string('stat_2_title')->nullable();
                $table->string('stat_2_value')->nullable();
                $table->string('stat_3_title')->nullable();
                $table->string('stat_3_value')->nullable();
                
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 6. Career Banner Gallery
        if (!Schema::hasTable('career_banner_gallery')) {
            Schema::create('career_banner_gallery', function (Blueprint $table) {
                $table->id();
                $table->foreignId('career_banner_id')->constrained('career_banners')->cascadeOnDelete();
                $table->string('image');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        // 7. Career Applications
        if (!Schema::hasTable('career_applications')) {
            Schema::create('career_applications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('career_id')->constrained('careers')->cascadeOnDelete();
                $table->string('full_name');
                $table->string('email');
                $table->string('phone');
                $table->string('resume');
                $table->text('cover_letter')->nullable();
                $table->string('linkedin_url')->nullable();
                $table->string('portfolio_url')->nullable();
                $table->string('status')->default('New'); // New, Reviewed, Shortlisted, Rejected, Hired
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('career_applications');
        Schema::dropIfExists('career_banner_gallery');
        Schema::dropIfExists('career_banners');
        Schema::dropIfExists('career_contact_information');
        Schema::dropIfExists('career_resources');
        Schema::dropIfExists('careers');
        Schema::dropIfExists('career_categories');
    }
};
