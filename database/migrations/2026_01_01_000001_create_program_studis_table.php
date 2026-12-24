<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->string('jenjang', 10);
            $table->string('akreditasi', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->text('prospek_karier')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_studis');
    }
};
