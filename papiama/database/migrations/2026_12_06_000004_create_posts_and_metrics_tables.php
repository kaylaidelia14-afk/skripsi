<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ig_media_id', 50)->unique();
            $table->enum('media_type', ['IMAGE', 'VIDEO', 'CAROUSEL_ALBUM']);
            $table->enum('media_product_type', ['FEED', 'REELS']);
            $table->enum('format', ['foto', 'carousel', 'reels']);
            $table->text('caption')->nullable();
            $table->unsignedSmallInteger('caption_length')->default(0);
            $table->string('permalink', 255)->nullable();
            $table->string('thumbnail_url', 500)->nullable();
            $table->dateTime('posted_at');
            $table->boolean('category_locked')->default(false);
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('reach')->default(0);
            $table->decimal('engagement_rate', 6, 2)->default(0);
            $table->timestamps();

            $table->index('posted_at');
            $table->index('category_id');
            $table->index('format');
        });

        Schema::create('hashtag_post', function (Blueprint $table) {
            $table->foreignId('hashtag_id')->constrained()->cascadeOnDelete();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();

            $table->primary(['hashtag_id', 'post_id']);
        });

        Schema::create('post_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('reach')->default(0);
            $table->unsignedInteger('likes')->default(0);
            $table->unsignedInteger('comments')->default(0);
            $table->unsignedInteger('shares')->default(0);
            $table->unsignedInteger('saves')->default(0);
            $table->unsignedInteger('avg_watch_ms')->nullable();
            $table->timestamps();

            $table->unique(['post_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_metrics');
        Schema::dropIfExists('hashtag_post');
        Schema::dropIfExists('posts');
    }
};
