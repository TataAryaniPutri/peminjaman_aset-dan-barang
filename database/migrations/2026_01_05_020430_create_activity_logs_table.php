<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::create('activity_logs', function (Blueprint $table) {
        $table->id();
        $table->string('user'); // Mencatat siapa yang melakukan [cite: 15]
        $table->string('action'); // Create/Update/Delete [cite: 15]
        $table->text('description'); // Deskripsi perubahan [cite: 15, 16]
        $table->timestamp('time'); // Waktu kejadian [cite: 15]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
