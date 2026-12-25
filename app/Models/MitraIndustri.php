<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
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

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $like = '%' . mb_strtolower($keyword) . '%';

        return $query->where(function (Builder $sub) use ($like) {
            $sub->whereRaw('LOWER(nama_perusahaan) LIKE ?', [$like])
                ->orWhereRaw('LOWER(sektor) LIKE ?', [$like]);
        });
    }
}
