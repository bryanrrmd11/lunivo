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
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('team_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('social_account_id')->nullable()->constrained()->onDelete('set null');
            $table->text('content');
            $table->json('media_paths')->nullable();
            $table->enum('platform', [
                'instagram', 'twitter', 'facebook',
                'linkedin', 'tiktok', 'youtube'
            ]);
            $table->enum('status', [
                'draft', 'scheduled', 'published', 'failed'
            ])->default('draft');
            $table->string('post_url')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->string('hashtags')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};