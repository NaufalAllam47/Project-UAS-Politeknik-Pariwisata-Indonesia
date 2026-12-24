<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitraIndustri extends Model
{
    protected $table = 'mitra_industris';

    protected $fillable = [
        'nama_perusahaan',
        'sektor',
        'logo_path',
        'website_url',
    ];

    protected $casts = [];
}
