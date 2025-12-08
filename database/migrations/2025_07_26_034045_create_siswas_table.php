<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();      
           //$table->foreignId('user_id')->constrained()->onDelete('cascade');
             $table->string('nama_lengkap'); 
            $table->string('nis')->unique(); // NIS
            $table->string('sekolah');
            $table->string('jurusan');
            $table->string('alamat')->nullable(); // Alamat rumah
            $table->string('telepon')->nullable(); // No Telepon
            $table->enum('jenis_kelamin', ['L', 'P']); // Laki-laki / Perempuan
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
