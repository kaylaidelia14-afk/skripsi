<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('instagram_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('ig_user_id', 50)->unique();
            $table->string('username', 50);
            $table->string('name', 150)->nullable();
            $table->string('profile_picture_url', 500)->nullable();
            $table->text('access_token');
            $table->timestamp('token_expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('account_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instagram_account_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('followers_count')->default(0);
            $table->integer('new_followers')->default(0);
            $table->unsignedInteger('reach')->default(0);
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('profile_views')->default(0);
            $table->unsignedInteger('website_clicks')->default(0);
            $table->timestamps();

            $table->unique(['instagram_account_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_metrics');
        Schema::dropIfExists('instagram_accounts');
    }
};
