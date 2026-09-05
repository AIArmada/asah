<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('training_course_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('organization')->nullable();
            $table->date('event_date')->nullable();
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
            $table->text('source_folder_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'event_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_events');
    }
};
