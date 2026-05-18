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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        // Foreign Key: Vendors table se connect karne ke liye
        $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
        
        $table->string('order_id', 50)->nullable();
        $table->decimal('amount', 10, 2);
        $table->enum('status', ['pending', 'paid', 'failed'])->default('pending');
        $table->string('payment_method', 100);
        $table->text('notes')->nullable();
        
        $table->timestamps(); // created_at aur updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
