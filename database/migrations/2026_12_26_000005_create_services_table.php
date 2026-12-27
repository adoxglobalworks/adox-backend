<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('services')) {
            Schema::create('services', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('category')->nullable()->index();
                $table->string('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->string('icon')->nullable();
                $table->string('image')->nullable();
                $table->json('features')->nullable();
                $table->json('faqs')->nullable();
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
        Schema::dropIfExists('services');
    }
};
