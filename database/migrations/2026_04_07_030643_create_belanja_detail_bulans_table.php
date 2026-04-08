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
        Schema::create('belanja_detail_bulans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('belanja_detail_id')
                ->constrained('belanja_details')
                ->cascadeOnDelete();

            $table->foreignId('jenis_belanja_id')
                ->constrained('jenis_belanjas');

            $table->tinyInteger('bulan'); // 1-12
            $table->integer('target')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('belanja_detail_bulans');
    }
};
