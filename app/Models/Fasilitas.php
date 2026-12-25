<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'program_studi_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $like = '%' . mb_strtolower($keyword) . '%';

        return $query->where(function (Builder $sub) use ($like) {
            $sub->whereRaw('LOWER(nama) LIKE ?', [$like])
                ->orWhereRaw('LOWER(kategori) LIKE ?', [$like])
                ->orWhereRaw('LOWER(deskripsi) LIKE ?', [$like]);
        });
    }
}
