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
        // 1. Inquiry Types
        if (!Schema::hasTable('contact_inquiry_types')) {
            Schema::create('contact_inquiry_types', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true); // is_active
                $table->timestamps();
            });
        }

        // 2. Job Titles
        if (!Schema::hasTable('contact_job_titles')) {
            Schema::create('contact_job_titles', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 3. Industries
        if (!Schema::hasTable('contact_industries')) {
            Schema::create('contact_industries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 4. Revenue Ranges
        if (!Schema::hasTable('contact_revenue_ranges')) {
            Schema::create('contact_revenue_ranges', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 5. Employee Ranges
        if (!Schema::hasTable('contact_employee_ranges')) {
            Schema::create('contact_employee_ranges', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 6. Countries
        if (!Schema::hasTable('contact_countries')) {
            Schema::create('contact_countries', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('phone_code')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 7. Contact Resources (Sidebar Resources)
        if (!Schema::hasTable('contact_resources')) {
            Schema::create('contact_resources', function (Blueprint $table) {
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

        // 8. Contact Information (details like address, phone, etc.)
        if (!Schema::hasTable('contact_informations')) {
            Schema::create('contact_informations', function (Blueprint $table) {
                $table->id();
                $table->string('office_name')->default('Head Office');
                $table->text('office_address')->nullable();
                $table->text('map_url')->nullable();
                $table->string('phone_number')->nullable();
                $table->string('email_address')->nullable();
                $table->string('whatsapp_number')->nullable();
                $table->string('support_email')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // 9. Contact Submissions
        if (!Schema::hasTable('contact_submissions')) {
            Schema::create('contact_submissions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('inquiry_type_id')->nullable()->constrained('contact_inquiry_types')->nullOnDelete();
                $table->string('first_name');
                $table->string('last_name');
                $table->string('job_title');
                $table->string('business_email');
                $table->foreignId('country_id')->nullable()->constrained('contact_countries')->nullOnDelete();
                $table->string('phone_number')->nullable();
                $table->string('organization_name')->nullable();
                $table->foreignId('industry_id')->nullable()->constrained('contact_industries')->nullOnDelete();
                $table->foreignId('annual_revenue_id')->nullable()->constrained('contact_revenue_ranges')->nullOnDelete();
                $table->foreignId('employee_range_id')->nullable()->constrained('contact_employee_ranges')->nullOnDelete();
                $table->text('message')->nullable();
                $table->string('ip_address')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->string('status')->default('New'); // New, In Progress, Contacted, Closed
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_submissions');
        Schema::dropIfExists('contact_informations');
        Schema::dropIfExists('contact_resources');
        Schema::dropIfExists('contact_countries');
        Schema::dropIfExists('contact_employee_ranges');
        Schema::dropIfExists('contact_revenue_ranges');
        Schema::dropIfExists('contact_industries');
        Schema::dropIfExists('contact_job_titles');
        Schema::dropIfExists('contact_inquiry_types');
    }
};
