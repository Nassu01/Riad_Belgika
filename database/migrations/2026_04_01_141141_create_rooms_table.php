<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();

            $table->json('title');
            $table->string('slug')->unique();

            $table->json('short_description')->nullable();
            $table->json('description')->nullable();

            $table->unsignedInteger('capacity')->nullable();
            $table->string('size')->nullable();
            $table->string('price_note')->nullable();

            $table->string('featured_image')->nullable();
            $table->json('gallery_images')->nullable();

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
        Schema::dropIfExists('rooms');
    }
};