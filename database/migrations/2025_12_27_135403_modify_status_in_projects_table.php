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
        // Assuming MySQL
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE projects MODIFY COLUMN status ENUM('Pending', 'On Progress', 'Selesai', 'Menunggu Review') DEFAULT 'Pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE projects MODIFY COLUMN status ENUM('Pending', 'On Progress', 'Selesai') DEFAULT 'Pending'");
    }
};
