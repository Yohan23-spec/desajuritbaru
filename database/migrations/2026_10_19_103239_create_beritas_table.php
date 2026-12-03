<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique(); // URL ramah SEO, contoh: /berita/rapat-desa
            $table->string('category'); // Kategori: Berita, Pengumuman, Agenda
            $table->string('image')->nullable(); // Nama file gambar sampul
            $table->text('excerpt'); // Ringkasan singkat untuk halaman depan
            $table->longText('content'); // Isi lengkap berita/artikel
            $table->string('author'); // Nama penulis (Admin)
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('beritas');
    }
};