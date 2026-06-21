<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affected_areas', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_area', 150);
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
            $table->enum('tingkat_risiko', ['rendah', 'sedang', 'tinggi'])
                  ->default('sedang');
            // luas_ha dihitung otomatis via PostGIS
            // disimpan juga untuk performa
            $table->decimal('luas_ha', 10, 2)->nullable();
            $table->text('deskripsi')->nullable();
            $table->foreignId('province_id')
                  ->constrained('provinces')
                  ->onDelete('restrict');
            $table->timestamps();
        });

        // Kolom geometri Polygon
        DB::statement(
            'ALTER TABLE affected_areas
             ADD COLUMN geom GEOMETRY(Polygon, 4326)'
        );

        // Spatial index
        DB::statement(
            'CREATE INDEX idx_affected_areas_geom
             ON affected_areas USING GIST(geom)'
        );

        // Index untuk filter
        DB::statement(
            'CREATE INDEX idx_affected_areas_risiko
             ON affected_areas(tingkat_risiko)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('affected_areas');
    }
};
