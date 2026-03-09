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
        Schema::create('expenditures', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['medicine', 'electricity', 'water', 'rent', 'maintenance', 'supplies', 'other'])->default('other');
            $table->string('description');
            $table->decimal('amount', 12, 2);
            $table->date('expenditure_date');
            $table->foreignId('supplier_id')->nullable()->constrained()->onDelete('set null');
            $table->string('reference_number')->nullable();
            $table->enum('payment_status', ['pending', 'paid'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenditures');
    }
};
