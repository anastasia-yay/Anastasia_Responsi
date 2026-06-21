<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evacuation_routes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_jalur', 150);
            $table->enum('jenis_bencana', [
                'banjir',
                'cuaca_ekstrem',
                'erupsi_gunung_api',
                'gelombang_pasang_abrasi',
                'gempa_bumi',
                'kebakaran_hutan_lahan',
                'kekeringan',
                'tanah_longsor',
                'tsunami',
            ]);
            $table->enum('status', ['baik', 'rusak', 'sedang'])
                  ->default('baik');
            // panjang_km dihitung otomatis dari geom via PostGIS
            // tapi disimpan juga untuk performa query
            $table->decimal('panjang_km', 8, 2)->nullable();
            $table->text('keterangan')->nullable();
            $table->foreignId('province_id')
                  ->constrained('provinces')
                  ->onDelete('restrict');
            $table->timestamps();
        });

        // Kolom geometri LineString
        DB::statement(
            'ALTER TABLE evacuation_routes
             ADD COLUMN geom GEOMETRY(LineString, 4326)'
        );

        // Spatial index
        DB::statement(
            'CREATE INDEX idx_evacuation_routes_geom
             ON evacuation_routes USING GIST(geom)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('evacuation_routes');
    }
};
