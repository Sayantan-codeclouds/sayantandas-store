<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // links to users
            $table->string('receipt')->nullable(); // your receipt id (optional)
            $table->string('razorpay_order_id')->nullable();
            $table->string('razorpay_payment_id')->nullable();
            $table->string('razorpay_signature')->nullable();
            $table->bigInteger('amount')->default(0); // store in paise (integer)
            $table->string('currency', 10)->default('INR');
            $table->string('method')->nullable(); // e.g. card, upi
            $table->string('status')->default('created'); // created / paid / failed / refunded
            $table->json('payload')->nullable(); // raw response for debugging
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('payments');
    }
};
