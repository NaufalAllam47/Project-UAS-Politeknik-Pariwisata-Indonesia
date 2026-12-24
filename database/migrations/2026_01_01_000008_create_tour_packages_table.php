<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->string('nama_paket', 180);
            $table->string('slug', 200)->unique();
            $table->string('durasi', 50)->nullable();
            $table->decimal('harga', 12, 2)->default(0);
            $table->unsignedInteger('kapasitas_min')->nullable();
            $table->unsignedInteger('kapasitas_max')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('fasilitas_termasuk')->nullable();
            $table->string('thumbnail_path', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
