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
        $table->foreignId('token_id')->constrained('guest_tokens')->onDelete('cascade');
        $table->string('contact_name', 255)->nullable();
        $table->string('email', 255)->nullable();
        $table->string('phone', 50)->nullable();
        $table->string('address', 500)->nullable();
        $table->dateTime('order_date');
        $table->string('status', 50)->default('Chờ xử lý');
        $table->text('note')->nullable();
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
