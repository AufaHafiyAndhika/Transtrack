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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('wilayah');
            $table->string('jenis_pekerjaan');
            $table->foreignId('teknisi_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['Pending', 'On Progress', 'Selesai'])->default('Pending');
            $table->enum('prioritas', ['Low', 'Medium', 'High'])->default('Medium');
            $table->date('tanggal_pengerjaan');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};

