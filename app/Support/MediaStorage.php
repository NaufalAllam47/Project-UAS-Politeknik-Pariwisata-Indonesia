<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;

/**
 * Penyimpanan media unggahan admin pada disk "public" (storage/app/public).
 * Nama berkas dibuat acak oleh Laravel dan ekstensi mengikuti MIME hasil deteksi,
 * bukan nama asli dari klien.
 */
class MediaStorage
{
    /**
     * Direktori yang diizinkan untuk unggahan CMS.
     *
     * @var array<int, string>
     */
    public const DIRECTORIES = [
        'uploads/berita',
        'uploads/fasilitas',
        'uploads/tour-packages',
        'uploads/galeri/gambar',
        'uploads/galeri/video',
        'uploads/mitra',
        'uploads/brosur',
        'uploads/pengaturan',
    ];

    /**
     * Simpan berkas unggahan dan kembalikan path relatif terhadap disk public.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');

        if (! in_array($directory, self::DIRECTORIES, true)) {
            throw new InvalidArgumentException('Direktori unggahan tidak diizinkan: ' . $directory);
        }

        $path = $file->store($directory, 'public');

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Berkas gagal disimpan ke penyimpanan media.');
        }

        return $path;
    }

    /**
     * Hapus berkas ungahan CMS. Path eksternal atau aset publik bawaan diabaikan.
     */
    public static function delete(?string $path): void
    {
        $path = ltrim(trim((string) $path), '/');

        if ($path === '' || str_contains($path, '..')) {
            return;
        }

        if (! str_starts_with($path, 'uploads/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
