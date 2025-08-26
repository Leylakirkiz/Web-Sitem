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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Kullanıcının adı veya tam adı
            $table->string('email')->unique(); // Kullanıcının e-posta adresi (benzersiz olmalı)
            $table->timestamp('email_verified_at')->nullable(); // E-posta doğrulama tarihi (isteğe bağlı)
            $table->string('password');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
