<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Creates additive administrative region tables for Indonesia:
     * - provinces (Provinsi)
     * - cities (Kabupaten / Kota)
     * - districts (Kecamatan)
     * - villages (Kelurahan / Desa)
     */
    public function up(): void
    {
        // 1. Provinces (Provinsi)
        Schema::create('provinces', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique()->comment('BPS/Kemendagri Province Code (e.g. "31")');
            $table->string('name', 100)->index()->comment('Name of the province (e.g. "DKI JAKARTA")');
            $table->timestamps();
        });

        // 2. Cities / Regencies (Kabupaten / Kota)
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('province_id')
                ->constrained('provinces')
                ->cascadeOnDelete()
                ->comment('Foreign Key to provinces table');
            $table->string('code', 10)->unique()->comment('BPS/Kemendagri City Code (e.g. "3171")');
            $table->string('name', 100)->index()->comment('Name of Kabupaten/Kota');
            $table->enum('type', ['kabupaten', 'kota'])->default('kabupaten')->index();
            $table->string('postal_code', 10)->nullable()->index();
            $table->timestamps();

            // Composite index for fast geolocation / province-filtered searches
            $table->index(['province_id', 'name']);
        });

        // 3. Districts (Kecamatan)
        Schema::create('districts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')
                ->constrained('cities')
                ->cascadeOnDelete()
                ->comment('Foreign Key to cities table');
            $table->string('code', 10)->unique()->comment('BPS/Kemendagri District Code (e.g. "3171010")');
            $table->string('name', 100)->index()->comment('Name of Kecamatan');
            $table->timestamps();

            // Composite index for fast city-filtered district queries
            $table->index(['city_id', 'name']);
        });

        // 4. Villages (Kelurahan / Desa)
        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('district_id')
                ->constrained('districts')
                ->cascadeOnDelete()
                ->comment('Foreign Key to districts table');
            $table->string('code', 10)->unique()->comment('BPS/Kemendagri Village Code (e.g. "3171010001")');
            $table->string('name', 100)->index()->comment('Name of Kelurahan/Desa');
            $table->string('postal_code', 10)->nullable()->index()->comment('Postal Code of the Village');
            $table->timestamps();

            // Composite index for fast district-filtered village lookups & shipping cost queries
            $table->index(['district_id', 'name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('villages');
        Schema::dropIfExists('districts');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('provinces');
    }
};
