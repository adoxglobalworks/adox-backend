<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            if (Schema::hasColumn('career_applications', 'career_id')) {
                $table->foreignId('career_id')->nullable()->change();
            }
            if (!Schema::hasColumn('career_applications', 'role')) {
                $table->string('role')->nullable()->after('career_id');
            }
            if (!Schema::hasColumn('career_applications', 'experience')) {
                $table->string('experience')->nullable()->after('role');
            }
            if (!Schema::hasColumn('career_applications', 'consent_given')) {
                $table->boolean('consent_given')->default(false)->after('portfolio_url');
            }
            if (!Schema::hasColumn('career_applications', 'source')) {
                $table->string('source')->nullable()->after('consent_given');
            }
        });
    }

    public function down(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $columns = array_filter(
                ['role', 'experience', 'consent_given', 'source'],
                fn (string $column) => Schema::hasColumn('career_applications', $column)
            );

            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
