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
        Schema::create('membership_fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->date('month');
            $table->decimal('amount', 8, 2);
            $table->date('due_date');
            $table->date('paid_at')->nullable();
            $table->enum('status', ['paid', 'unpaid', 'delayed', 'critical'])->default('unpaid');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'card'])->nullable();
            $table->string('invoice_number', 50)->nullable();
            $table->string('transaction_number', 100)->nullable();
            $table->string('authorization_number', 100)->nullable();
            $table->string('document_path', 255)->nullable();
            $table->timestamps();

            $table->index(['player_id', 'status', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('membership_fees');
    }
};
