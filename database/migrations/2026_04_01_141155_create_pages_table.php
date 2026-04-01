<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();

            $table->string('key')->unique();
            $table->string('slug')->unique();

            $table->json('title');
            $table->json('subtitle')->nullable();

            $table->json('hero_title')->nullable();
            $table->json('hero_subtitle')->nullable();
            $table->json('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->json('hero_button_text')->nullable();
            $table->string('hero_button_link')->nullable();

            $table->json('content')->nullable();
            $table->json('gallery_images')->nullable();
            $table->json('sections')->nullable();

            $table->boolean('is_published')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();

            $table->json('meta_title')->nullable();
            $table->json('meta_description')->nullable();
            $table->string('og_image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};