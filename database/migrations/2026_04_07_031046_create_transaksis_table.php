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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique(); // nomor transaksi

            $table->foreignId('kegiatan_id')->constrained();
            $table->foreignId('pendapatan_id')->constrained();

            $table->foreignId('bendahara_id')->constrained('users');

            $table->dateTime('tanggal_nota');
            $table->dateTime('tanggal_realisasi');

            $table->string('no_bukti')->unique();
            $table->string('penerima');

            $table->integer('grand_total')->default(0);

            $table->enum('status', ['draft', 'posted'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
