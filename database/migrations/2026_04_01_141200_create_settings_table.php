<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            $table->string('site_name')->nullable();
            $table->json('site_tagline')->nullable();

            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();

            $table->json('navbar_links')->nullable();
            $table->json('footer_links')->nullable();

            $table->string('airbnb_url')->nullable();
            $table->string('booking_url')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->text('whatsapp_message')->nullable();

            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->text('contact_address')->nullable();
            $table->string('google_maps_url')->nullable();

            $table->string('instagram_url')->nullable();
            $table->string('facebook_url')->nullable();

            $table->json('footer_text')->nullable();

            $table->json('default_meta_title')->nullable();
            $table->json('default_meta_description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};