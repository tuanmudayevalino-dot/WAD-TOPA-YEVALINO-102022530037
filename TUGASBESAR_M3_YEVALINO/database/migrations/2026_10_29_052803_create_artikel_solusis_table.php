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
        Schema::create('artikel_solusis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->enum('kategori', ['Jaringan & Wi-Fi', 'Hardware', 'Software']);
            $table->string('penulis');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikel_solusis');
    }
};
