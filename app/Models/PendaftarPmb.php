<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftarPmb extends Model
{
    /**
     * @var array<string, string>
     */
    public const STATUS_LABELS = [
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];

    /**
     * @var array<string, string>
     */
    public const STATUS_VARIANTS = [
        'baru' => 'warning',
        'diproses' => 'gold',
        'diterima' => 'success',
        'ditolak' => 'danger',
    ];

    protected $table = 'pendaftar_pmbs';

    protected $fillable = [
        'jadwal_pmb_id',
        'program_studi_id',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'email',
        'no_hp',
        'alamat',
        'asal_sekolah',
        'tahun_lulus',
        'status',
        'catatan_admin',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'jadwal_pmb_id' => 'integer',
        'program_studi_id' => 'integer',
        'tanggal_lahir' => 'date',
        'tahun_lulus' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (PendaftarPmb $pendaftar): void {
            if (blank($pendaftar->nomor_pendaftaran)) {
                $pendaftar->nomor_pendaftaran = self::generateNomorPendaftaran();
            }

            if (blank($pendaftar->status)) {
                $pendaftar->status = 'baru';
            }
        });
    }

    /**
     * Buat nomor pendaftaran unik secara berurutan di sisi PHP,
     * contoh: PMB-2026-0001.
     */
    public static function generateNomorPendaftaran(): string
    {
        $prefix = 'PMB-' . now()->format('Y') . '-';

        // Pencarian prefix portabel untuk MySQL/MariaDB dan PostgreSQL (LIKE peka huruf besar/kecil di PostgreSQL).
        $last = self::query()
            ->whereRaw('LOWER(nomor_pendaftaran) LIKE ?', [mb_strtolower($prefix) . '%'])
            ->orderByDesc('nomor_pendaftaran')
            ->value('nomor_pendaftaran');

        $next = 1;

        if (is_string($last) && preg_match('/-(\d+)$/', $last, $matches) === 1) {
            $next = ((int) $matches[1]) + 1;
        }

        do {
            $nomor = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $exists = self::query()->where('nomor_pendaftaran', $nomor)->exists();
            $next++;
        } while ($exists);

        return $nomor;
    }

    public function jadwalPmb(): BelongsTo
    {
        return $this->belongsTo(JadwalPmb::class, 'jadwal_pmb_id');
    }

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        $like = '%' . mb_strtolower($term) . '%';

        return $query->where(function (Builder $query) use ($like): void {
            foreach (['nomor_pendaftaran', 'nama_lengkap', 'nik', 'email', 'no_hp', 'asal_sekolah'] as $column) {
                $query->orWhereRaw('LOWER(' . $column . ') LIKE ?', [$like]);
            }
        });
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusVariant(): string
    {
        return self::STATUS_VARIANTS[$this->status] ?? 'neutral';
    }

    public function jenisKelaminLabel(): string
    {
        return match ((string) $this->jenis_kelamin) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => '-',
        };
    }
}
