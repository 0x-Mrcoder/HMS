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
        Schema::table('nursing_notes', function (Blueprint $table) {
            $table->foreignId('nurse_id')->nullable()->after('visit_id')->constrained('users')->nullOnDelete();
            $table->renameColumn('note_type', 'type');
            $table->string('nurse_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('nursing_notes', function (Blueprint $table) {
            $table->dropForeign(['nurse_id']);
            $table->dropColumn('nurse_id');
            $table->renameColumn('type', 'note_type');
            $table->string('nurse_name')->nullable(false)->change();
        });
    }
};
