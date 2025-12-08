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
    Schema::create('tempat_pkls', function (Blueprint $table) {
        $table->id();
        $table->string('nama'); // Nama Tempat PKL
        $table->string('alamat');
        $table->string('pembimbing'); // pembimbing sekolah
        $table->string('nama_pemimpin_dudika')->nullable();
        $table->string('nama_pembimbing_industri')->nullable();
        $table->string('telepon')->nullable();
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tempat_pkls');
    }
};
