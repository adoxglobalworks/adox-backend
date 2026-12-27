<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('service_categories')) {
            Schema::create('service_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->string('icon')->nullable();
                $table->string('image')->nullable();
                $table->string('enquiry_label')->nullable();
                $table->string('seo_title')->nullable();
                $table->text('seo_description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true)->index();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('services') && !Schema::hasColumn('services', 'service_category_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->foreignId('service_category_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('service_categories')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('services') && Schema::hasColumn('services', 'service_category_id')) {
            Schema::table('services', function (Blueprint $table) {
                $table->dropConstrainedForeignId('service_category_id');
            });
        }

        Schema::dropIfExists('service_categories');
    }
};
