<?php

namespace App\Models;

use App\Support\DemoContent;
use App\Support\Slug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class TourPackage extends Model
{
    protected $table = 'tour_packages';

    protected $fillable = [
        'program_studi_id',
        'nama_paket',
        'slug',
        'durasi',
        'harga',
        'kapasitas_min',
        'kapasitas_max',
        'deskripsi',
        'fasilitas_termasuk',
        'thumbnail_path',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'program_studi_id' => 'integer',
        'harga' => 'decimal:2',
        'kapasitas_min' => 'integer',
        'kapasitas_max' => 'integer',
        'fasilitas_termasuk' => 'array',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $tourPackage): void {
            if (! $tourPackage->exists || blank($tourPackage->slug) || $tourPackage->isDirty('slug')) {
                $tourPackage->slug = Slug::unique(
                    $tourPackage,
                    (string) $tourPackage->nama_paket,
                    $tourPackage->slug,
                    'slug',
                    200
                );
            }
        });
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(Gallery::class, 'tour_package_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        $keyword = trim((string) $keyword);

        if ($keyword === '') {
            return $query;
        }

        $like = '%' . mb_strtolower($keyword) . '%';

        return $query->where(function (Builder $sub) use ($like) {
            $sub->whereRaw('LOWER(nama_paket) LIKE ?', [$like])
                ->orWhereRaw('LOWER(durasi) LIKE ?', [$like]);
        });
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if (! Schema::hasTable($this->getTable())) {
            return DemoContent::findTourPackage((string) $value);
        }

        return parent::resolveRouteBinding($value, $field);
    }
}
