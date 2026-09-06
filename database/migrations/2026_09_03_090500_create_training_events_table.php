<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->date('event_date')->nullable();
            $table->string('event_period')->nullable();
            $table->string('venue')->nullable();
            $table->string('format')->nullable();
            $table->string('audience')->nullable();
            $table->text('summary')->nullable();
            $table->text('story')->nullable();
            $table->json('outcomes')->nullable();
            $table->text('testimonial_quote')->nullable();
            $table->string('testimonial_name')->nullable();
            $table->string('testimonial_role')->nullable();
            $table->string('testimonial_organization')->nullable();
            $table->timestamp('testimonial_consent_at')->nullable();
            $table->text('source_folder_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'event_date']);
            $table->index(['is_published', 'is_featured', 'event_date'], 'training_events_public_featured_date_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_events');
    }
};
