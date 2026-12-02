<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('daily_fee_advance_payments')) return;

        Schema::create('daily_fee_advance_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->date('payment_date');              // date money was handed over
            $table->unsignedInteger('days_paid');      // how many days this covers
            $table->decimal('amount_per_day', 10, 2);  // rate at time of payment
            $table->decimal('total_amount',   10, 2);  // days_paid × amount_per_day
            $table->string('payment_method', 40)->default('cash'); // cash | momo | bank_transfer | cheque
            $table->string('receipt_number', 80)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_fee_advance_payments');
    }
};
