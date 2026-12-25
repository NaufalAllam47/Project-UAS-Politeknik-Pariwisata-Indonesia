<?php

namespace App\Models;

use App\Support\DemoContent;
use App\Support\Slug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class ProgramStudi extends Model
{
    use HasFactory;

    protected $table = 'program_studis';

    protected $fillable = [
        'nama',
        'slug',
        'jenjang',
        'akreditasi',
        'deskripsi',
        'prospek_karier',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $programStudi): void {
            if (! $programStudi->exists || blank($programStudi->slug) || $programStudi->isDirty('slug')) {
                $programStudi->slug = Slug::unique(
                    $programStudi,
                    (string) $programStudi->nama,
                    $programStudi->slug,
                    'slug',
                    180
                );
            }
        });
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class, 'program_studi_id');
    }

    public function tourPackages(): HasMany
    {
        return $this->hasMany(TourPackage::class, 'program_studi_id');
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
            $sub->whereRaw('LOWER(nama) LIKE ?', [$like])
                ->orWhereRaw('LOWER(jenjang) LIKE ?', [$like])
                ->orWhereRaw('LOWER(akreditasi) LIKE ?', [$like]);
        });
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if (! Schema::hasTable($this->getTable())) {
            return DemoContent::findProdi((string) $value);
        }

        return parent::resolveRouteBinding($value, $field);
    }
}
