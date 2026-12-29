<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nilai yang Diizinkan (pengganti enum database)
    |--------------------------------------------------------------------------
    | Seluruh kolom kategori/status disimpan sebagai string agar portabel antara
    | MySQL/MariaDB dan PostgreSQL. Validasi nilai diizinkan dilakukan di sini.
    */

    'roles' => ['admin', 'editor'],

    'jenjang' => ['D3', 'D4'],

    'kategori_berita' => ['berita', 'pengumuman', 'agenda'],

    'kategori_galeri' => ['fasilitas', 'praktik', 'event', 'wisata_edukasi'],

    'media_type' => ['image', 'video'],

    'status_pesan' => ['baru', 'dibaca', 'dibalas'],

    'jenis_kelamin' => ['L', 'P'],

    'status_pendaftar' => ['baru', 'diproses', 'diterima', 'ditolak'],

    'akreditasi_saran' => ['Unggul', 'Baik Sekali', 'Baik', 'A', 'B', 'C'],

    /*
    |--------------------------------------------------------------------------
    | Batas Validasi Unggahan
    |--------------------------------------------------------------------------
    */

    'upload' => [
        // Disk penyimpanan media CMS: "s3" (S3-compatible/Supabase Storage)
        // bila kredensial AWS tersedia, atau "public" (storage:link) untuk lokal.
        'disk' => (static function (): string {
            $clean = static function ($value): ?string {
                if ($value === null) {
                    return null;
                }

                $value = trim((string) $value);

                if (strlen($value) >= 2) {
                    $first = $value[0];
                    $last = $value[strlen($value) - 1];

                    if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                        $value = substr($value, 1, -1);
                    }
                }

                return $value === '' ? null : $value;
            };

            $envFirst = static function (string $key) use ($clean): ?string {
                return $clean(env($key)) ?? $clean(env('AWS_' . substr($key, 3)));
            };

            $forced = $clean(env('MEDIA_DISK'));

            if ($forced !== null) {
                return strtolower($forced) === 's3' ? 's3' : 'public';
            }

            if (env('APP_ENV') === 'testing') {
                return 'public';
            }

            $hasKey = $envFirst('S3_ACCESS_KEY_ID') !== null;
            $hasSecret = $envFirst('S3_SECRET_ACCESS_KEY') !== null;
            $hasTarget = $envFirst('S3_BUCKET') !== null || $envFirst('S3_URL') !== null;

            return ($hasKey && $hasSecret && $hasTarget) ? 's3' : 'public';
        })(),
        'image_mimes' => 'jpg,jpeg,png,webp',
        'image_mimetypes' => 'image/jpeg,image/png,image/webp',
        'image_max_kb' => 2048,
        'logo_max_kb' => 1024,
        'gallery_image_max_kb' => 4096,
        'video_mimes' => 'mp4,webm',
        'video_mimetypes' => 'video/mp4,video/webm',
        'video_max_kb' => 51200,
        'pdf_mimes' => 'pdf',
        'pdf_mimetypes' => 'application/pdf',
        'pdf_max_kb' => 5120,
    ],

];
