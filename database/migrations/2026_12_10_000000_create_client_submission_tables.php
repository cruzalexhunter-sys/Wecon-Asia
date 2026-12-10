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
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 120);
            $table->string('last_name', 120);
            $table->string('business_email', 190);
            $table->string('contact_number', 60);
            $table->string('job_title', 120)->nullable();
            $table->string('company_name', 150);
            $table->string('purpose', 150);
            $table->text('details');
            $table->json('brands')->nullable();
            $table->json('collaborations')->nullable();
            $table->string('collaborations_other', 250)->nullable();
            $table->boolean('consent_agreed')->default(true);
            $table->timestamps();
        });

        Schema::create('interest_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('work_email', 190);
            $table->string('job_title', 150)->nullable();
            $table->string('company', 150)->nullable();
            $table->json('publications');
            $table->json('interests')->nullable();
            $table->text('message');
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });

        Schema::create('media_kit_requests', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name', 120)->default('MARKETECH APAC');
            $table->string('first_name', 120);
            $table->string('last_name', 120);
            $table->string('job_title', 150);
            $table->string('country', 120);
            $table->string('company_name', 150);
            $table->string('industry', 120);
            $table->string('business_email', 190);
            $table->string('contact_number', 60);
            $table->boolean('consent_agreed')->default(true);
            $table->timestamps();
        });

        Schema::create('sponsorship_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name', 120)->default('MARKETECH APAC');
            $table->string('first_name', 120);
            $table->string('last_name', 120);
            $table->string('job_title', 150);
            $table->string('business_email', 190);
            $table->string('contact_number', 60);
            $table->string('company_name', 150);
            $table->boolean('consent_agreed')->default(true);
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150)->nullable();
            $table->string('email', 190)->unique();
            $table->json('interests')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('sponsorship_inquiries');
        Schema::dropIfExists('media_kit_requests');
        Schema::dropIfExists('interest_submissions');
        Schema::dropIfExists('contact_inquiries');
    }
};
