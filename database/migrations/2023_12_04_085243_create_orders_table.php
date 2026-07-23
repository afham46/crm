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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone_number');
            $table->text('order_number');
            $table->text('word_count');
            $table->string('deadline');
            $table->string('comment');
            $table->string('status');
            $table->text('user_responsible');
            $table->text('description');
            $table->text('file');
            $table->text('total_amount');
            $table->text('amount_paid');
            $table->text('remaining_amount');
            $table->string('remaining_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
