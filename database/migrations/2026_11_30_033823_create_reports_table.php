<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('lokasi_sungai');
            $table->dateTime('waktu_laporan');
            $table->enum('kategori_pencemaran', [
                'Limbah Industri',
                'Sampah Rumah Tangga',
                'Limbah Pertanian',
                'Lainnya',
            ]);
            $table->text('deskripsi');
            $table->enum('status_penanganan', [
                'Perlu Penanganan',
                'Segera Ditangani',
                'Dalam Monitoring',
                'Selesai',
            ])->default('Perlu Penanganan');
            $table->string('bukti_path')->nullable();
            $table->string('bukti_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};