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

    protected $casts = [
        'tour_package_id' => 'integer',
        'is_featured' => 'boolean',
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
}
