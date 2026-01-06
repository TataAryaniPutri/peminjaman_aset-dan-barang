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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('asset_id')->constrained()->onDelete('cascade');
        $table->enum('tipe', ['masuk', 'keluar']); // [cite: 21]
        $table->integer('jumlah');
        $table->date('rencana_kembali')->nullable();
        $table->date('aktual_kembali')->nullable();
        $table->integer('denda')->default(0); // [cite: 43]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
