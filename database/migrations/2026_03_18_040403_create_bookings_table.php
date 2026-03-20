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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users'); // Siapa yang buat
            $table->foreignId('vehicle_id')->constrained('vehicles'); // Mobil apa
            $table->foreignId('driver_id')->constrained('users'); // Siapa supirnya
            
            // Persetujuan Berjenjang (Poin C dari soal)
            $table->foreignId('approver_1_id')->constrained('users');
            $table->foreignId('approver_2_id')->constrained('users');
            $table->enum('status_1', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('status_2', ['pending', 'approved', 'rejected'])->default('pending');
            
            // Waktu Pemakaian
            $table->dateTime('start_date');
            $table->dateTime('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
