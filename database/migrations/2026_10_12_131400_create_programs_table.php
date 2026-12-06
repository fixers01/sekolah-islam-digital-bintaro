<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program');         // field 1
            $table->text('deskripsi');              // field 2
            $table->string('kategori');             // field 3 (Akademik / Tahfidz / Digital / Bahasa)
            $table->string('jenjang');              // field 4 (SD / SMP / SMA)
            $table->string('durasi');               // field 5 (misal: "6 Bulan", "1 Tahun")
            $table->string('gambar');               // field 6 ✅ (path/URL gambar)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
