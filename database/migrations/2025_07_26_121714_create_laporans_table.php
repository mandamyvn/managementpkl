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
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
              $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
                // Field baru sesuai kebutuhan
            $table->date('tanggal_laporan'); // tanggal isi laporan
            $table->string('tempat_pkl'); // nama tempat PKL
            $table->string('nama_instruktur'); // instruktur pembimbing lapangan
            $table->string('nama_guru_pembimbing'); // guru pembimbing sekolah
            $table->string('nama_proyek'); // proyek yang dikerjakan
            $table->text('perencanaan'); // perencanaan kegiatan
            $table->text('pelaksanaan'); // pelaksanaan kegiatan
            $table->text('hasil'); // hasil kegiatan
        $table->integer('minggu_ke');
        $table->text('catatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
