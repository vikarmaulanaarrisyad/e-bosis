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
        Schema::create('belanja_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('belanja_id')
                ->constrained('belanjas')
                ->cascadeOnDelete();

            $table->foreignId('pendapatan_id')
                ->constrained('pendapatans')
                ->cascadeOnDelete();

            $table->foreignId('jenis_belanja_id')
                ->constrained('jenis_belanjas');

            // KOEFISIEN 1
            $table->integer('koef_1_target')->default(0);
            $table->string('koef_1_satuan')->nullable();

            // KOEFISIEN 2
            $table->integer('koef_2_target')->default(0);
            $table->string('koef_2_satuan')->nullable();

            // HARGA
            $table->integer('harga_satuan');

            // TOTAL
            $table->integer('subtotal');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('belanja_details');
    }
};
