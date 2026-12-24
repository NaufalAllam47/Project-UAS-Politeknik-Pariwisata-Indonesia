<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $fillable = [
        'program_studi_id',
        'nama',
        'kategori',
        'deskripsi',
        'gambar_path',
    ];

    protected $casts = [
        'program_studi_id' => 'integer',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }
}
