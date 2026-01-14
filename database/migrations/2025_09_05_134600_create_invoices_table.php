<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('user_id'); // Foreign key to users table
            $table->unsignedBigInteger('shop_id'); // Foreign key to shops table
            $table->string('invoice_number')->unique(); // Add invoice_number column
            $table->decimal('subtotal', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->decimal('advance', 10, 2)->default(0.00); // New column for advance with default value
            $table->string('status')->default('pending'); // e.g., pending, partial, completed
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('shop_id')->references('id')->on('shops')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('invoices');
    }
}
