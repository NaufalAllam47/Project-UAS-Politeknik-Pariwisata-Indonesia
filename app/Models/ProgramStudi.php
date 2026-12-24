<?php

namespace App\Models;

use App\Support\DemoContent;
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

    protected $casts = [
        'is_active' => 'boolean',
    ];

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

    public function resolveRouteBinding($value, $field = null)
    {
        if (! Schema::hasTable($this->getTable())) {
            return DemoContent::findProdi((string) $value);
        }

        return parent::resolveRouteBinding($value, $field);
    }
}
