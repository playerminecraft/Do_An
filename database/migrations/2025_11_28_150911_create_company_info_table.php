<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('company_info', function (Blueprint $table) {
            $table->id();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('zalo_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('tiktok_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('map_url')->nullable();
            $table->text('working_hours')->nullable();
            $table->timestamps();
        });

        DB::table('company_info')->insert([
            'email' => 'contact@example.com',
            'phone' => '0123 456 789',
            'address' => 'Hải Phòng, Việt Nam',
            'facebook_url' => 'https://facebook.com/yourpage',
            'zalo_url' => 'https://zalo.me/yourzalo',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('company_info');
    }
};