<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portfolios')) {
            Schema::create('portfolios', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->nullable()->index(); // social, web, branding, ads, photo
                $table->string('industry')->nullable()->index(); // ecommerce, healthcare, education, hospitality, realestate, finance
                $table->string('client_name')->nullable();
                $table->string('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->string('image')->nullable();
                $table->json('gallery')->nullable();
                $table->json('results')->nullable();
                $table->string('project_url')->nullable();
                $table->string('seo_title')->nullable();
                $table->text('seo_description')->nullable();
                $table->boolean('is_featured')->default(false)->index();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true)->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
