<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_event_media', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('training_event_id')->constrained()->cascadeOnDelete();
            $table->string('media_type')->default('image');
            $table->string('storage_disk')->default('local');
            $table->string('storage_path')->nullable();
            $table->text('external_url')->nullable();
            $table->text('source_url')->nullable();
            $table->string('original_name')->nullable();
            $table->text('caption')->nullable();
            $table->text('alt_text')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['training_event_id', 'media_type', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_event_media');
    }
};
