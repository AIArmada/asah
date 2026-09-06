<?php

declare(strict_types=1);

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
        foreach ($this->ownerIndexes() as $tableName => $indexName) {
            if (! Schema::hasTable($tableName) || ! Schema::hasIndex($tableName, $indexName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
                $table->dropIndex($indexName);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach ($this->ownerIndexes() as $tableName => $indexName) {
            if (! Schema::hasTable($tableName) || Schema::hasIndex($tableName, $indexName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($indexName): void {
                $table->index(['owner_type', 'owner_id'], $indexName);
            });
        }
    }

    /**
     * @return array<string, string>
     */
    private function ownerIndexes(): array
    {
        return [
            config('ticketing.database.tables.ticket_types', 'ticket_types') => 'ticket_types_owner_idx',
            config('ticketing.database.tables.ticket_type_components', 'ticket_type_components') => 'ticket_type_components_owner_idx',
            config('ticketing.database.tables.ticket_type_products', 'ticket_type_products') => 'ticket_type_products_owner_idx',
            config('ticketing.database.tables.ticket_type_seating_options', 'ticket_type_seating_options') => 'ticket_type_seating_options_owner_idx',
            config('ticketing.database.tables.pass_holders', 'ticket_pass_holders') => 'pass_holders_owner_idx',
            config('ticketing.database.tables.pass_transfers', 'ticket_pass_transfers') => 'pass_transfers_owner_idx',
        ];
    }
};
