<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portfolio_categories')) {
            Schema::create('portfolio_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('short_description')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('status')->default(true)->index();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('portfolios') && !Schema::hasColumn('portfolios', 'portfolio_category_id')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->foreignId('portfolio_category_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('portfolio_categories')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portfolios') && Schema::hasColumn('portfolios', 'portfolio_category_id')) {
            Schema::table('portfolios', function (Blueprint $table) {
                $table->dropConstrainedForeignId('portfolio_category_id');
            });
        }

        Schema::dropIfExists('portfolio_categories');
    }
};
