<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('security_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('user_name');
            $table->string('user_role');
            $table->string('action'); // screenshot_attempt / copy_attempt
            $table->string('book_id');
            $table->string('book_title');
            $table->text('details');
            $table->string('severity'); // low / medium / high
            $table->string('ip_address')->nullable();
            $table->timestamps(); // Menghasilkan kolom created_at & updated_at otomatis
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('security_logs');
    }
};