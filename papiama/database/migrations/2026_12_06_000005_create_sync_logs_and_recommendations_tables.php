<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['berjalan', 'berhasil', 'gagal'])->default('berjalan');
            $table->unsignedInteger('posts_synced')->default(0);
            $table->unsignedInteger('metrics_synced')->default(0);
            $table->text('message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });

        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('format', ['foto', 'carousel', 'reels']);
            $table->string('title', 255);
            $table->text('reason');
            $table->decimal('score', 5, 2)->default(0);
            $table->unsignedTinyInteger('suggested_day');
            $table->unsignedTinyInteger('suggested_hour');
            $table->enum('status', ['baru', 'diterima', 'ditolak', 'dibuat'])->default('baru');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->date('period_start');
            $table->date('period_end');
            $table->timestamps();
        });

        Schema::create('post_recommendation', function (Blueprint $table) {
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();

            $table->primary(['post_id', 'recommendation_id']);
        });

        Schema::create('hashtag_recommendation', function (Blueprint $table) {
            $table->foreignId('hashtag_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recommendation_id')->constrained()->cascadeOnDelete();

            $table->primary(['hashtag_id', 'recommendation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hashtag_recommendation');
        Schema::dropIfExists('post_recommendation');
        Schema::dropIfExists('recommendations');
        Schema::dropIfExists('sync_logs');
    }
};
