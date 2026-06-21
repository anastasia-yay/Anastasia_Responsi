<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('disaster_points', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('nama_kejadian', 150);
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
            $table->date('tanggal_kejadian');
            $table->integer('jumlah_korban')->default(0);
            $table->bigInteger('kerugian_juta')->default(0);
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('aktif');
            // FK ke provinsi
            $table->foreignId('province_id')
                  ->constrained('provinces')
                  ->onDelete('restrict');
            $table->timestamps();
        });

        // Kolom geometri Point
        DB::statement(
            'ALTER TABLE disaster_points
             ADD COLUMN geom GEOMETRY(Point, 4326)'
        );

        // Spatial index
        DB::statement(
            'CREATE INDEX idx_disaster_points_geom
             ON disaster_points USING GIST(geom)'
        );

        // Index untuk filter cepat
        DB::statement(
            'CREATE INDEX idx_disaster_points_jenis
             ON disaster_points(jenis_bencana)'
        );
        DB::statement(
            'CREATE INDEX idx_disaster_points_tanggal
             ON disaster_points(tanggal_kejadian)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('disaster_points');
    }
};
