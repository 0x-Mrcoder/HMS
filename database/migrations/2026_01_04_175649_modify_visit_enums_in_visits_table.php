<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     * 
     * Note: SQLite doesn't support MODIFY COLUMN or ENUM types.
     * We use string columns with application-level validation instead.
     */
    public function up(): void
    {
        // For SQLite, we'll update the default values using a different approach
        // Since the columns already exist as strings (SQLite doesn't have ENUM),
        // we just need to ensure new records get the correct defaults

        // SQLite doesn't support altering column defaults directly,
        // but Laravel's string columns work fine for enum-like values.
        // The application layer handles the validation of allowed values.

        // If you need to change existing data, you can do:
        // DB::table('visits')->whereNull('visit_type')->update(['visit_type' => 'consultation']);
        // DB::table('visits')->whereNull('status')->update(['status' => 'pending_doctor']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No changes to reverse since we're not modifying the schema
    }
};
