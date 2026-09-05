<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_events', function (Blueprint $table): void {
            $table->string('event_period')->nullable()->after('event_date');
        });
    }

    public function down(): void
    {
        Schema::table('training_events', function (Blueprint $table): void {
            $table->dropColumn('event_period');
        });
    }
};
