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
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->string('transaction_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            
            // Customer Information
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone')->nullable();
            $table->text('customer_address')->nullable();
            
            // Financial Details
            $table->decimal('subtotal', 10, 2);
            $table->decimal('tax_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('shipping_fee', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            
            // Payment Information
            $table->string('payment_method');
            $table->enum('payment_status', ['pending', 'completed', 'failed', 'refunded'])->default('completed');
            $table->string('currency', 3)->default('USD');
            $table->timestamp('transaction_date');
            
            // Additional Information
            $table->text('notes')->nullable();
            
            // Company Information
            $table->string('company_name')->nullable();
            $table->text('company_address')->nullable();
            $table->string('company_phone')->nullable();
            $table->string('company_email')->nullable();
            $table->string('company_tax_id')->nullable();
            $table->string('company_logo')->nullable();
            
            // Receipt Items (JSON)
            $table->json('receipt_items');
            
            // Status and Tracking
            $table->enum('status', ['draft', 'sent', 'viewed', 'archived'])->default('draft');
            $table->boolean('sent_to_customer')->default(false);
            $table->boolean('sent_to_tax_officer')->default(false);
            $table->string('pdf_path')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('receipt_number');
            $table->index('transaction_id');
            $table->index('order_id');
            $table->index('customer_email');
            $table->index('transaction_date');
            $table->index('payment_status');
            
            // Foreign key (if you have orders table)
            // $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
