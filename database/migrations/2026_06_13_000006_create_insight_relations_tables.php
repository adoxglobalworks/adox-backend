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
        Schema::create('insight_category_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insight_id')->constrained('insights')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('insight_categories')->cascadeOnDelete();

            $table->unique(['insight_id', 'category_id'], 'insight_cat_unique');
        });

        Schema::create('insight_role_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insight_id')->constrained('insights')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('insight_roles')->cascadeOnDelete();

            $table->unique(['insight_id', 'role_id'], 'insight_role_unique');
        });

        Schema::create('insight_industry_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insight_id')->constrained('insights')->cascadeOnDelete();
            $table->foreignId('industry_id')->constrained('insight_industries')->cascadeOnDelete();

            $table->unique(['insight_id', 'industry_id'], 'insight_ind_unique');
        });

        Schema::create('insight_tag_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insight_id')->constrained('insights')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('insight_tags')->cascadeOnDelete();

            $table->unique(['insight_id', 'tag_id'], 'insight_tag_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insight_tag_relations');
        Schema::dropIfExists('insight_industry_relations');
        Schema::dropIfExists('insight_role_relations');
        Schema::dropIfExists('insight_category_relations');
    }
};
