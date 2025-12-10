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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name', 255);
            $table->string('image_url', 255)->nullable();
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->onDelete('cascade');
            $table->foreignId('unit_id')->nullable()->constrained('product_units')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('set null'); 
            $table->decimal('price', 15, 2)->nullable();
            $table->string('specification', 255)->nullable();
            $table->string('origin', 255)->nullable();
            $table->string('supplier', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('status', 50)->default('hidden');
            $table->integer('expiry_period')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
