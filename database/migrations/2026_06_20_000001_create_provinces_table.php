<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Aktifkan ekstensi PostGIS jika belum aktif
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');

        Schema::create('provinces', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('kode_wilayah', 10)->unique();
            $table->string('nama_provinsi', 100);
            $table->decimal('latitude', 10, 6);
            $table->decimal('longitude', 10, 6);
            $table->timestamps();
        });

        // Tambah kolom geometry Point (centroid provinsi)
        DB::statement(
            'ALTER TABLE provinces
             ADD COLUMN geom GEOMETRY(Point, 4326)'
        );

        // Tambah kolom geometry Polygon (batas wilayah provinsi)
        // Diisi via QGIS/GeoServer atau import shapefile
        DB::statement(
            'ALTER TABLE provinces
             ADD COLUMN geom_polygon GEOMETRY(MultiPolygon, 4326)'
        );

        // Spatial index
        DB::statement(
            'CREATE INDEX idx_provinces_geom
             ON provinces USING GIST(geom)'
        );
        DB::statement(
            'CREATE INDEX idx_provinces_geom_polygon
             ON provinces USING GIST(geom_polygon)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('provinces');
    }
};
