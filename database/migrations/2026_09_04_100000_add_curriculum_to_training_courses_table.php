<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_courses', function (Blueprint $table): void {
            $table->json('modules')->nullable()->after('description');
            $table->json('outcomes')->nullable()->after('modules');
            $table->decimal('price_per_pax', 10, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('training_courses', function (Blueprint $table): void {
            $table->dropColumn(['modules', 'outcomes']);
        });
    }
};
