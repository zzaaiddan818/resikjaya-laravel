<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('worker_applications', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pekerja');
            $table->string('nik_pekerja', 32);
            $table->text('alamat_pekerja');
            $table->string('email_pekerja')->unique();
            $table->string('password_hash');
            $table->string('telepon_pekerja', 30);
            $table->string('sumber_lowongan');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('worker_applications');
    }
};
