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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_name')->index(); // contoh: 'default', 'medical_records'
            $table->text('description'); // contoh: 'Created medical record'
            $table->foreignId('causer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('subject_type')->nullable(); // Model class
            $table->unsignedBigInteger('subject_id')->nullable(); // Model ID
            $table->string('event')->nullable(); // created, updated, deleted
            $table->json('properties')->nullable(); // before/after data
            $table->timestamp('logged_at')->useCurrent();
            $table->timestamps();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['causer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
