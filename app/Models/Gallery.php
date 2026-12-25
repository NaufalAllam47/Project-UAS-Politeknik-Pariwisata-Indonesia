<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    protected $table = 'galleries';

    protected $fillable = [
        'tour_package_id',
        'judul',
        'kategori',
        'media_type',
        'file_path',
        'caption',
        'is_featured',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'tour_package_id' => 'integer',
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class, 'tour_package_id');
    }

    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        return $kategori
            ? $query->where('kategori', $kategori)
            : $query;
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $like = '%' . mb_strtolower($keyword) . '%';

        return $query->where(function (Builder $sub) use ($like) {
            $sub->whereRaw('LOWER(judul) LIKE ?', [$like])
                ->orWhereRaw('LOWER(caption) LIKE ?', [$like]);
        });
    }
}
