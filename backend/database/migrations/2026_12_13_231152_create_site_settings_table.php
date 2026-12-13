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
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();

            // Identity & Global Info
            $table->string('site_title')->default('Churchill Emmanuel — Systems Engineer');
            $table->string('owner_name')->default('Churchill Emmanuel');
            $table->string('designation')->default('Systems Engineer');
            $table->text('short_bio')->nullable();
            $table->string('contact_email')->nullable();

            // Hero Section
            $table->string('hero_eyebrow')->default('Engineered For Impact.');
            $table->string('hero_headline')->default('Scalable Digital Systems');
            $table->text('hero_intro')->nullable();
            $table->string('hero_primary_cta_label')->default('View Projects');
            $table->string('hero_primary_cta_url')->default('#work');
            $table->string('hero_secondary_cta_label')->default('Start a Project');
            $table->string('hero_secondary_cta_url')->default('#contact');
            $table->string('hero_micro_line')->nullable();

            // CTA Banner
            $table->string('cta_heading')->nullable();
            $table->text('cta_subtitle')->nullable();
            $table->string('cta_button_label')->default('Start a Project');
            $table->string('cta_button_url')->nullable();

            // Availability & Footer
            $table->boolean('is_available')->default(true);
            $table->string('availability_text')->default('Available for work');
            $table->json('social_links')->nullable();
            $table->string('footer_text')->nullable();
            $table->string('copyright_year')->default('2026');

            // SEO Defaults
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
