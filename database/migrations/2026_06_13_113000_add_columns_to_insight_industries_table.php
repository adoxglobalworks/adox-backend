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
        Schema::table('insight_industries', function (Blueprint $table) {
            $table->longText('description')->nullable()->after('slug');
            $table->string('featured_image')->nullable()->after('description');
            $table->integer('sort_order')->default(0)->after('featured_image');
            
            // SEO Fields
            $table->string('meta_title')->nullable()->after('status');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->text('meta_keywords')->nullable()->after('meta_description');
            $table->string('canonical_url')->nullable()->after('meta_keywords');
            $table->string('og_image')->nullable()->after('canonical_url');
            $table->json('schema_json')->nullable()->after('og_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('insight_industries', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'featured_image',
                'sort_order',
                'meta_title',
                'meta_description',
                'meta_keywords',
                'canonical_url',
                'og_image',
                'schema_json'
            ]);
        });
    }
};
