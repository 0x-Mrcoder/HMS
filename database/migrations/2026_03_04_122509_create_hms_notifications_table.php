<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hms_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // e.g. lab_result_ready, nurse_escalation, surgery_update
            $table->string('title');
            $table->text('body')->nullable();
            $table->string('link')->nullable();   // URL to navigate to on click
            $table->boolean('is_urgent')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->nullableMorphs('notifiable'); // optional: link to any model
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hms_notifications');
    }
};
