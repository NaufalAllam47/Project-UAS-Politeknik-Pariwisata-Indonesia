<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pmbs', function (Blueprint $table) {
            $table->id();
            $table->string('gelombang', 80);
            $table->string('jalur_masuk', 100);
            $table->date('tanggal_buka');
            $table->date('tanggal_tutup');
            $table->decimal('biaya_daftar', 12, 2)->default(0);
            $table->string('brosur_url', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pmbs');
    }
};
