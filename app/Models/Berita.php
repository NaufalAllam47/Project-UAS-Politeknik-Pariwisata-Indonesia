<?php

namespace App\Models;

use App\Support\DemoContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class Berita extends Model
{
    protected $table = 'beritas';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'konten',
        'thumbnail_path',
        'published_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'published_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        return $kategori
            ? $query->where('kategori', $kategori)
            : $query;
    }

    /**
     * Pencarian teks portabel untuk MySQL/MariaDB dan PostgreSQL.
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $like = '%' . mb_strtolower($keyword) . '%';

        return $query->where(function (Builder $sub) use ($like) {
            $sub->whereRaw('LOWER(judul) LIKE ?', [$like])
                ->orWhereRaw('LOWER(konten) LIKE ?', [$like]);
        });
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if (! Schema::hasTable($this->getTable())) {
            return DemoContent::findBerita((string) $value);
        }

        return parent::resolveRouteBinding($value, $field);
    }
}
