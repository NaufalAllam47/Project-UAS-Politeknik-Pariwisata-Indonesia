<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftar_pmbs', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pendaftaran', 30)->unique();
            $table->foreignId('jadwal_pmb_id')->nullable()->constrained('jadwal_pmbs')->nullOnDelete();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->string('nama_lengkap', 150);
            $table->string('nik', 16)->unique();
            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin', 1);
            $table->string('email', 150)->unique();
            $table->string('no_hp', 25);
            $table->text('alamat');
            $table->string('asal_sekolah', 150);
            $table->smallInteger('tahun_lulus');
            $table->string('status', 20)->default('baru')->index();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftar_pmbs');
    }
};
