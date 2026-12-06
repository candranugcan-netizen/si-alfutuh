<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_berita')) {
            Schema::create('taud_berita', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->string('judul');
                $table->string('slug');
                $table->longText('konten');
                $table->string('gambar')->nullable();
                $table->enum('status', ['Publish', 'Draft'])->default('Publish');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_berita');
    }
};
