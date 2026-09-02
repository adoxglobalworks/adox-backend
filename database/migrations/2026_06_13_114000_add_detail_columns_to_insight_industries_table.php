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
            $table->json('challenges')->nullable()->after('schema_json');
            $table->json('insights_banner')->nullable()->after('challenges');
            $table->json('solutions')->nullable()->after('insights_banner');
            $table->json('leadership_message')->nullable()->after('solutions');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('insight_industries', function (Blueprint $table) {
            $table->dropColumn([
                'challenges',
                'insights_banner',
                'solutions',
                'leadership_message'
            ]);
        });
    }
};
