<?php

namespace App\Models;

use App\Support\DemoContent;
use App\Support\Slug;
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

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'integer',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $berita): void {
            if (! $berita->exists || blank($berita->slug) || $berita->isDirty('slug')) {
                $berita->slug = Slug::unique(
                    $berita,
                    (string) $berita->judul,
                    $berita->slug,
                    'slug',
                    220
                );
            }
        });
    }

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

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where(function (Builder $sub) {
            $sub->whereNull('published_at')
                ->orWhere('published_at', '>', now());
        });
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
