<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('labs', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 3)->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('tagline');
            $table->text('summary');
            $table->string('accent')->default('#EDEDED');
            $table->string('accent_dark')->default('#EDEDED');
            $table->string('image_url')->nullable();
            $table->unsignedTinyInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('is_active')->default(true);
        });

        Schema::create('pages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('page_type')->default('standard');
            $table->text('excerpt')->nullable();
            $table->json('content')->nullable();
            $table->string('hero_image_url')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->string('og_image_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'published_at']);
        });

        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('body')->nullable();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at')->nullable();
            $table->string('venue')->nullable();
            $table->string('image_url')->nullable();
            $table->string('registration_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['starts_at', 'status']);
        });

        Schema::create('services', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('body')->nullable();
            $table->string('image_url')->nullable();
            $table->string('cta_label')->default('Contact us');
            $table->string('cta_url')->default('/contact');
            $table->unsignedTinyInteger('display_order')->default(0);
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('milestones', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->date('occurred_on');
            $table->text('summary');
            $table->string('image_url')->nullable();
            $table->string('external_url')->nullable();
            $table->string('status')->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('partners', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('website_url')->nullable();
            $table->string('logo_url')->nullable();
            $table->text('summary')->nullable();
            $table->unsignedTinyInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lab_partner', function (Blueprint $table): void {
            $table->foreignId('lab_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partner_id')->constrained()->cascadeOnDelete();
            $table->primary(['lab_id', 'partner_id']);
        });

        Schema::create('impact_metrics', function (Blueprint $table): void {
            $table->id();
            $table->string('label');
            $table->decimal('value', 14, 2);
            $table->string('prefix')->nullable();
            $table->string('suffix')->nullable();
            $table->unsignedTinyInteger('decimal_places')->default(0);
            $table->unsignedTinyInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('question');
            $table->text('answer');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('applications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('application_type');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->date('date_of_birth')->nullable();
            $table->string('instrument_or_role')->nullable();
            $table->text('experience')->nullable();
            $table->json('payload')->nullable();
            $table->string('status')->default('new');
            $table->timestamp('consent_at');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['application_type', 'status']);
        });

        Schema::create('contact_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lab_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('status')->default('new');
            $table->timestamp('consent_at');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('status')->default('subscribed');
            $table->string('unsubscribe_token', 64)->unique();
            $table->timestamp('consent_at');
            $table->timestamp('unsubscribed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('donations', function (Blueprint $table): void {
            $table->id();
            $table->string('salutation')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('organisation')->nullable();
            $table->text('address');
            $table->string('postcode', 20);
            $table->string('city');
            $table->string('state');
            $table->string('country');
            $table->decimal('amount', 12, 2);
            $table->string('transfer_method');
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('receipt_requested')->default(false);
            $table->text('remarks')->nullable();
            $table->string('proof_path')->nullable();
            $table->string('receipt_number')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('consent_at');
            $table->timestamps();
            $table->softDeletes();
            $table->index('status');
        });

        Schema::create('in_kind_donations', function (Blueprint $table): void {
            $table->id();
            $table->string('salutation')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('organisation')->nullable();
            $table->string('donation_type');
            $table->text('description');
            $table->text('remarks')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('consent_at');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('redirects', function (Blueprint $table): void {
            $table->id();
            $table->string('source_path')->unique();
            $table->string('destination_path');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('in_kind_donations');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('contact_submissions');
        Schema::dropIfExists('applications');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('impact_metrics');
        Schema::dropIfExists('lab_partner');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('services');
        Schema::dropIfExists('events');
        Schema::dropIfExists('pages');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('lab_id');
            $table->dropColumn('is_active');
        });

        Schema::dropIfExists('labs');
    }
};
