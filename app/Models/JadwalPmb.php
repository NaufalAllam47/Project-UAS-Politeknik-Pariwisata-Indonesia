<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class JadwalPmb extends Model
{
    protected $table = 'jadwal_pmbs';

    protected $fillable = [
        'gelombang',
        'jalur_masuk',
        'tanggal_buka',
        'tanggal_tutup',
        'biaya_daftar',
        'brosur_url',
        'is_active',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal_buka' => 'date',
        'tanggal_tutup' => 'date',
        'biaya_daftar' => 'decimal:2',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Status gelombang berdasarkan tanggal saat ini.
     *
     * @return array{label: string, variant: string}
     */
    public function status(): array
    {
        if (! $this->is_active) {
            return ['label' => 'Nonaktif', 'variant' => 'neutral'];
        }

        $today = Carbon::today();
        $buka = $this->tanggal_buka;
        $tutup = $this->tanggal_tutup;

        if ($buka && $today->lt($buka)) {
            return ['label' => 'Segera Dibuka', 'variant' => 'warning'];
        }

        if ($tutup && $today->gt($tutup)) {
            return ['label' => 'Ditutup', 'variant' => 'neutral'];
        }

        return ['label' => 'Sedang Dibuka', 'variant' => 'success'];
    }
}
