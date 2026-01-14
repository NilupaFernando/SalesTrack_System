<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('payment_details', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('invoice_id'); // Foreign key to invoices table
            $table->string('payment_method')->nullable(); // Add payment_method column
            $table->string('cheque_number')->nullable(); // Cheque number (if payment method is cheque)
            $table->date('cheque_date')->nullable(); // Cheque date (if payment method is cheque)
            $table->decimal('amount', 10, 2); // Payment amount
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraint
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('payment_details');
    }
}
