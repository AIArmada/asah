<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 254);
            $table->string('organisation', 160)->nullable();
            $table->string('team_size', 32)->nullable();
            $table->text('work_challenge');
            $table->string('preferred_format', 32)->nullable();
            $table->string('timing', 120)->nullable();
            $table->timestamp('consented_at')->nullable();
            $table->string('source_page', 2048)->nullable();
            $table->string('status', 32)->default('new')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_enquiries');
    }
};
