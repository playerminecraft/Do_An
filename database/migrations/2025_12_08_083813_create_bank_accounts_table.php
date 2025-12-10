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
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name');       // Tên ngân hàng
            $table->string('account_number');  // Số tài khoản
            $table->string('account_name');    // Chủ tài khoản
            $table->string('branch')->nullable(); // Chi nhánh (nếu cần)
            $table->string('qr_code')->nullable(); // Đường dẫn ảnh QR code
            $table->boolean('active')->default(true); // Trạng thái hiển thị
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_accounts');
    }
};
