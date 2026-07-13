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
    Schema::create('collections', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Judul koleksi/materi
        $table->string('file_path'); // Lokasi file yang diunggah (pdf/doc/zip)
        $table->text('description')->nullable(); // Deskripsi opsional
        $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade'); // Siapa admin yang unggah
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collections');
    }
};
