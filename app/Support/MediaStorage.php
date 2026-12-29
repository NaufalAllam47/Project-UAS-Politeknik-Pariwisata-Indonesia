<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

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
     * Disk aktif untuk media unggahan CMS.
     */
    public static function disk(): string
    {
        $disk = (string) config('portal.upload.disk', 'public');

        return $disk === 's3' ? 's3' : 'public';
    }

    /**
     * URL publik untuk path media unggahan CMS.
     */
    public static function url(string $path): string
    {
        $path = ltrim(trim($path), '/');

        if (self::disk() === 's3') {
            return Storage::disk('s3')->url($path);
        }

        return asset('storage/' . $path);
    }

    /**
     * Simpan berkas unggahan dan kembalikan path relatif terhadap disk media.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $directory = trim($directory, '/');

        if (! in_array($directory, self::DIRECTORIES, true)) {
            throw new InvalidArgumentException('Direktori unggahan tidak diizinkan: ' . $directory);
        }

        try {
            $path = $file->store($directory, self::disk());
        } catch (Throwable $e) {
            $reason = $e->getMessage();
            $previous = $e->getPrevious();

            if ($previous && $previous->getMessage() !== '' && $previous->getMessage() !== $reason) {
                $reason .= ' | ' . $previous->getMessage();
            }

            throw new RuntimeException(
                'Gagal mengunggah ke penyimpanan media (' . self::disk() . '): ' . $reason,
                0,
                $e
            );
        }

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Berkas gagal disimpan ke penyimpanan media (' . self::disk() . ').');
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

        Storage::disk(self::disk())->delete($path);
    }
}
