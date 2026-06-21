<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disaster_statistics', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->foreignId('province_id')
                  ->constrained('provinces')
                  ->onDelete('cascade');
            $table->year('tahun');
            $table->integer('banjir')->default(0);
            $table->integer('cuaca_ekstrem')->default(0);
            $table->integer('erupsi_gunung_api')->default(0);
            $table->integer('gelombang_pasang_abrasi')->default(0);
            $table->integer('gempa_bumi')->default(0);
            $table->integer('kebakaran_hutan_lahan')->default(0);
            $table->integer('kekeringan')->default(0);
            $table->integer('tanah_longsor')->default(0);
            $table->integer('tsunami')->default(0);
            // Kolom kalkulasi total — bisa di-generate otomatis
            $table->integer('total_kejadian')
                  ->storedAs(
                      'banjir + cuaca_ekstrem + erupsi_gunung_api +
                       gelombang_pasang_abrasi + gempa_bumi +
                       kebakaran_hutan_lahan + kekeringan +
                       tanah_longsor + tsunami'
                  );
            $table->timestamps();

            // Satu provinsi satu record per tahun
            $table->unique(['province_id', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disaster_statistics');
    }
};
