<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('blog_comments')) {
            Schema::create('blog_comments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('insight_id')->nullable()->constrained('insights')->nullOnDelete();
                $table->string('blog_slug')->nullable()->index();
                $table->string('name');
                $table->string('email');
                $table->text('comment');
                $table->string('status')->default('pending')->index();
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('blog_comments');
    }
};
